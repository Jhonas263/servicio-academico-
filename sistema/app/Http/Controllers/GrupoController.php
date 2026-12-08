<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use App\Models\CicloEscolar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class GrupoController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'ciclo_escolar_id' => 'nullable|exists:ciclos_escolares,id',
            'grado' => 'nullable|integer|min:1|max:6',
            'buscar' => 'nullable|string|max:100',
        ]);

        $query = Grupo::with('cicloEscolar')
            ->withCount('inscripcionesActivas');

        if ($request->filled('ciclo_escolar_id')) {
            $query->where(
                'ciclo_escolar_id',
                $request->ciclo_escolar_id
            );
        }

        if ($request->filled('grado')) {
            $query->where('grado', $request->grado);
        }

        if ($request->filled('buscar')) {
            $buscar = trim($request->buscar);

            $query->where(function ($q) use ($buscar) {
                $q->where('nombre_grupo', 'like', "%{$buscar}%")
                    ->orWhereHas('cicloEscolar', function ($ciclo) use ($buscar) {
                        $ciclo->where('nombre', 'like', "%{$buscar}%");
                    });
            });
        }

        $grupos = $query
            ->orderByDesc('ciclo_escolar_id')
            ->orderBy('grado')
            ->orderBy('nombre_grupo')
            ->paginate(12)
            ->withQueryString();

        $ciclos = CicloEscolar::orderByDesc('fecha_inicio')->get();

        $totalGrupos = Grupo::count();

        $totalInscripciones = Grupo::withCount('inscripcionesActivas')
            ->get()
            ->sum('inscripciones_activas_count');

        $gruposVigentes = Grupo::whereHas('cicloEscolar', function ($q) {
            $q->where('activo', true)
                ->whereDate('fecha_inicio', '<=', today())
                ->whereDate('fecha_fin', '>=', today());
        })->count();

        return view('grupos', compact(
            'grupos',
            'ciclos',
            'totalGrupos',
            'totalInscripciones',
            'gruposVigentes'
        ));
    }

    public function create()
    {
        $ciclos = CicloEscolar::orderByDesc('fecha_inicio')->get();

        return view('grupos.create', compact('ciclos'));
    }

    public function store(Request $request)
    {
        $datos = $this->validarDatos($request);

        Grupo::create($datos);

        return redirect()
            ->route('grupos')
            ->with('exito', 'Grupo registrado correctamente.');
    }

    public function show(Grupo $grupo)
    {
        $grupo->load([
            'cicloEscolar',
            'docentes',
            'materias',
        ]);

        $inscripciones = $grupo->inscripciones()
            ->with('alumno')
            ->orderByDesc('fecha_inscripcion')
            ->paginate(15);

        return view('grupos.show', compact(
            'grupo',
            'inscripciones'
        ));
    }

    public function edit(Grupo $grupo)
    {
        $ciclos = CicloEscolar::orderByDesc('fecha_inicio')->get();

        return view('grupos.edit', compact('grupo', 'ciclos'));
    }

    public function update(Request $request, Grupo $grupo)
    {
        $datos = $this->validarDatos($request, $grupo);

        DB::transaction(function () use ($datos, $grupo) {
            $grupo = Grupo::lockForUpdate()->findOrFail($grupo->id);

            if (
                $grupo->inscripciones()->exists()
                || $grupo->docentes()->exists()
                || $grupo->materias()->exists()
            ) {
                if (
                    (int) $datos['ciclo_escolar_id'] !== $grupo->ciclo_escolar_id
                    || (int) $datos['grado'] !== $grupo->grado
                    || $datos['nombre_grupo'] !== $grupo->nombre_grupo
                ) {
                    throw ValidationException::withMessages([
                        'nombre_grupo' => 'No se puede cambiar la identidad de un grupo con registros asociados.',
                    ]);
                }
            }

            $ocupados = $grupo->inscripcionesActivas()->count();

            if (
                $datos['capacidad'] !== null
                && (int) $datos['capacidad'] < $ocupados
            ) {
                throw ValidationException::withMessages([
                    'capacidad' => 'La capacidad no puede ser menor al número de inscripciones activas.',
                ]);
            }

            $grupo->update($datos);
        });

        return redirect()
            ->route('grupos')
            ->with('exito', 'Grupo actualizado correctamente.');
    }

    private function validarDatos(
        Request $request,
        ?Grupo $grupo = null
    ): array {
        $nombre = $request->input('nombre_grupo');

        if (is_string($nombre)) {
            $request->merge([
                'nombre_grupo' => mb_strtoupper(trim($nombre)),
            ]);
        }

        return $request->validate([
            'ciclo_escolar_id' => [
                'required',
                'exists:ciclos_escolares,id',
            ],

            'grado' => [
                'required',
                'integer',
                'min:1',
                'max:6',
            ],

            'nombre_grupo' => [
                'required',
                'string',
                'max:10',
                'regex:/^[A-Z0-9-]+$/',

                Rule::unique('grupos', 'nombre_grupo')
                    ->where(function ($query) use ($request) {
                        return $query
                            ->where('ciclo_escolar_id', $request->ciclo_escolar_id)
                            ->where('grado', $request->grado);
                    })
                    ->ignore($grupo?->id),
            ],

            'capacidad' => [
                'present',
                'nullable',
                'integer',
                'min:1',
                'max:65535',
            ],
        ], [
            'ciclo_escolar_id.required' => 'Selecciona un ciclo escolar.',
            'ciclo_escolar_id.exists' => 'El ciclo escolar no existe.',
            'grado.required' => 'Selecciona un grado escolar.',
            'grado.integer' => 'El grado debe ser un número entero.',
            'grado.min' => 'El grado mínimo es primero.',
            'grado.max' => 'El grado máximo es sexto.',
            'nombre_grupo.required' => 'El nombre del grupo es obligatorio.',
            'nombre_grupo.string' => 'El nombre del grupo debe ser texto.',
            'nombre_grupo.max' => 'El nombre del grupo no puede superar los 10 caracteres.',
            'nombre_grupo.regex' => 'Utiliza únicamente letras, números o guiones.',
            'nombre_grupo.unique' => 'Ya existe este grado y grupo en el ciclo escolar seleccionado.',
            'capacidad.present' => 'El campo capacidad debe estar presente.',
            'capacidad.integer' => 'La capacidad debe ser un número entero.',
            'capacidad.min' => 'La capacidad mínima es de un alumno.',
            'capacidad.max' => 'La capacidad supera el límite permitido.',
        ]);
    }
}
