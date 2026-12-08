<?php

namespace App\Http\Controllers;

use App\Models\CicloEscolar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Inscripcion;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CicloEscolarController extends Controller
{
    public function index()
    {
        $ciclos = CicloEscolar::withCount('grupos')
            ->orderByDesc('fecha_inicio')
            ->paginate(10);

        $totalCiclos = CicloEscolar::count();

        $ciclosActivos = CicloEscolar::where('activo', true)
            ->count();

        $ciclosVigentes = CicloEscolar::where('activo', true)
            ->whereDate('fecha_inicio', '<=', today())
            ->whereDate('fecha_fin', '>=', today())
            ->count();

        return view('ciclos.index', compact(
            'ciclos',
            'totalCiclos',
            'ciclosActivos',
            'ciclosVigentes'
        ));
    }

    public function create()
    {
        return view('ciclos.create');
    }

    public function store(Request $request)
    {
        $datos = $this->validarDatos($request);

        $datos['activo'] = false;

        CicloEscolar::create($datos);

        return redirect()
            ->route('ciclos.index')
            ->with('exito', 'Ciclo escolar registrado correctamente.');
    }

    public function edit(CicloEscolar $ciclo)
    {
        return view('ciclos.edit', compact('ciclo'));
    }
public function update(
    Request $request,
    CicloEscolar $ciclo
) {
    $datos = $this->validarDatos($request, $ciclo);

    DB::transaction(function () use ($ciclo, $datos) {

        $registro = CicloEscolar::lockForUpdate()
            ->findOrFail($ciclo->id);

        $cambioFechas =
            $registro->fecha_inicio->format('Y-m-d')
                !== $datos['fecha_inicio']
            ||
            $registro->fecha_fin->format('Y-m-d')
                !== $datos['fecha_fin'];

        if ($cambioFechas) {

            $tieneInscripciones = Inscripcion::whereHas(
                'grupo',
                function ($query) use ($registro) {

                    $query->where(
                        'ciclo_escolar_id',
                        $registro->id
                    );

                }
            )->exists();

            if ($tieneInscripciones) {
                throw ValidationException::withMessages([
                    'fecha_inicio' => 'No se pueden modificar las fechas de un ciclo con historial de inscripciones.',
                ]);
            }

        }

        $registro->update($datos);

    }, 3);

    return redirect()
        ->route('ciclos.index')
        ->with('exito', 'Ciclo escolar actualizado correctamente.');
}
public function cambiarEstado(CicloEscolar $ciclo)
{
    $activo = DB::transaction(function () use ($ciclo) {

        $registro = CicloEscolar::lockForUpdate()
            ->findOrFail($ciclo->id);

        if (!$registro->activo && $registro->fecha_fin->lt(today())) {

            throw ValidationException::withMessages([
                'activo' => 'No se puede activar un ciclo escolar vencido.',
            ]);

        }

        if ($registro->activo && !$registro->fecha_fin->lt(today())) {

            $tieneInscripcionesActivas = Inscripcion::where(
                'estatus',
                'Activa'
            )
                ->whereHas('grupo', function ($query) use ($registro) {

                    $query->where(
                        'ciclo_escolar_id',
                        $registro->id
                    );

                })
                ->exists();

            if ($tieneInscripcionesActivas) {

                throw ValidationException::withMessages([
                    'activo' => 'No se puede desactivar un ciclo que todavía tiene inscripciones activas.',
                ]);

            }
        }

        $registro->update([
            'activo' => !$registro->activo,
        ]);

        return $registro->activo;

    }, 3);

    return redirect()
        ->route('ciclos.index')
        ->with(
            'exito',
            $activo
                ? 'Ciclo escolar activado correctamente.'
                : 'Ciclo escolar desactivado correctamente.'
        );
}
    private function validarDatos(
    Request $request,
    ?CicloEscolar $ciclo = null
): array {
    return $request->validate([
        'nombre' => [
            'required',
            'string',
            'max:20',
            Rule::unique('ciclos_escolares', 'nombre')
                ->ignore($ciclo?->id),
        ],

        'fecha_inicio' => [
            'required',
            'date_format:Y-m-d',
        ],

        'fecha_fin' => [
            'required',
            'date_format:Y-m-d',
            'after:fecha_inicio',
        ],
    ], [
        'nombre.required' => 'El nombre del ciclo escolar es obligatorio.',
        'nombre.string' => 'El nombre debe ser una cadena de texto.',
        'nombre.max' => 'El nombre no puede superar los 20 caracteres.',
        'nombre.unique' => 'Ya existe un ciclo escolar con ese nombre.',

        'fecha_inicio.required' => 'La fecha de inicio es obligatoria.',
        'fecha_inicio.date_format' => 'La fecha de inicio no es válida.',

        'fecha_fin.required' => 'La fecha de finalización es obligatoria.',
        'fecha_fin.date_format' => 'La fecha de finalización no es válida.',
        'fecha_fin.after' => 'La fecha de finalización debe ser posterior a la fecha de inicio.',
    ]);
    }
}
