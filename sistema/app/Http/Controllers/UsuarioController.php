<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = trim((string) $request->input('buscar', ''));

        $usuarios = User::query()
            ->when($busqueda !== '', function ($query) use ($busqueda) {
                $query->where(function ($consulta) use ($busqueda) {
                    $consulta->where('name', 'like', "%{$busqueda}%")
                        ->orWhere('email', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => User::count(),
            'activos' => User::where('activo', true)->count(),
            'inactivos' => User::where('activo', false)->count(),
            'roles' => count(User::ROLES),
        ];

        return view('usuarios.index', compact(
            'usuarios',
            'busqueda',
            'stats'
        ));
    }

    public function create(Request $request)
	{
	 $roles = $request->user()->rolesAsignables();
    	 return view('usuarios.create', compact('roles'));
	}

    public function store(Request $request)
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->email)),
        ]);

        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'rol' => [
                'required',
                Rule::in(array_keys($request->user()->rolesAsignables())),
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(10)->mixedCase()->numbers()->symbols(),
            ],
        ]);

        User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => $datos['password'],
            'rol' => $datos['rol'],
            'activo' => true,
        ]);

        return redirect()->route('usuarios.index')
            ->with('status', 'Usuario registrado correctamente.');
    }

    public function edit(Request $request, User $usuario)
	{
    		abort_unless(
        	$request->user()->puedeGestionarUsuario($usuario),
        	403,
        	'No tienes permisos para modificar esta cuenta.'
    	);

    	$roles = $request->user()->rolesAsignables();

    	return view('usuarios.edit', compact(
        	'usuario',
        	'roles'
    	));}

    
public function update(Request $request, User $usuario)
{
    $actor = $request->user();

    abort_unless(
        $actor->puedeGestionarUsuario($usuario),
        403
    );

    $roles = array_keys($actor->rolesAsignables());

    if ($actor->id === $usuario->id) {
        $roles = [$actor->rol];
    }

    $request->merge([
        'email' => Str::lower(trim((string) $request->email)),
    ]);

    $datos = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($usuario->id),
        ],
        'rol' => [
            'required',
            Rule::in($roles),
        ],
    ]);

    DB::transaction(function () use ($actor, $usuario, $datos) {

        $cuentas = User::whereIn('id', [
            $actor->id,
            $usuario->id,
        ])->orderBy('id')->lockForUpdate()->get()->keyBy('id');

        $actor = $cuentas->get($actor->id);
        $usuario = $cuentas->get($usuario->id);

        abort_unless(
            $actor && $usuario &&
            $actor->puedeGestionarUsuario($usuario),
            403
        );

        if ($actor->id === $usuario->id) {
            abort_unless($datos['rol'] === $usuario->rol, 403);
        } else {
            abort_unless(
                array_key_exists(
                    $datos['rol'],
                    $actor->rolesAsignables()
                ),
                403
            );
        }

        if ($usuario->email !== $datos['email']) {
            $usuario->email_verified_at = null;
        }
        $cambioRol = $usuario->rol !== $datos['rol'];

        $usuario->name = $datos['name'];
        $usuario->email = $datos['email'];
        $usuario->rol = $datos['rol'];

        if ($cambioRol) {
            $usuario->remember_token = Str::random(60);
        }

        $usuario->save();

        if ($cambioRol) {
            DB::table('sessions')
            ->where('user_id', $usuario->id)
            ->delete();
        }
   });

    return redirect()->route('usuarios.index')
        ->with('status', 'Usuario actualizado correctamente.');
    }

    
    
    public function cambiarEstado(Request $request, User $usuario)
    {
    $actor = $request->user();

    DB::transaction(function () use ($actor, $usuario) {

        $cuentas = User::whereIn('id', [
            $actor->id,
            $usuario->id,
        ])
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $actor = $cuentas->get($actor->id);
        $usuario = $cuentas->get($usuario->id);

        abort_unless(
            $actor && $usuario &&
            $actor->puedeGestionarUsuario($usuario),
            403,
            'No tienes permisos para cambiar esta cuenta.'
        );

        if ($actor->id === $usuario->id) {
            throw ValidationException::withMessages([
                'usuario' => 'No puedes desactivar tu propia cuenta.',
            ]);
        }

        $usuario->activo = !$usuario->activo;

        $usuario->remember_token = Str::random(60);

        $usuario->save();

        DB::table('sessions')
            ->where('user_id', $usuario->id)
            ->delete();
    });

    return redirect()->route('usuarios.index')
        ->with('status', 'Estado del usuario actualizado.');
    }


}
