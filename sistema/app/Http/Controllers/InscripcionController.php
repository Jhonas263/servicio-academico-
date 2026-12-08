<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Grupo;
use App\Models\Inscripcion;
use App\Services\InscripcionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InscripcionController extends Controller
{
    public function create(Grupo $grupo)
    {
        $grupo->load('cicloEscolar');

        if (!$grupo->cicloEscolar->estaVigente()) {
            return redirect()
                ->route('grupos.show', $grupo)
                ->withErrors([
                    'grupo_id' => 'El ciclo escolar no está vigente.',
                ]);
        }

        if (!$grupo->tieneCupo()) {
            return redirect()
                ->route('grupos.show', $grupo)
                ->withErrors([
                    'grupo_id' => 'El grupo no tiene lugares disponibles.',
                ]);
        }

        $alumnos = Alumno::where('estatus', 'Activo')
            ->whereDoesntHave('inscripciones', function ($query) use ($grupo) {

                $query->where(function ($q) use ($grupo) {

                    $q->where('grupo_id', $grupo->id)
                        ->orWhere(function ($activa) use ($grupo) {

                            $activa->where('estatus', 'Activa')
                                ->whereHas('grupo', function ($g) use ($grupo) {
                                    $g->where(
                                        'ciclo_escolar_id',
                                        $grupo->ciclo_escolar_id
                                    );
                                });

                        });

                });

            })
            ->orderBy('apellido_paterno')
            ->orderBy('apellido_materno')
            ->orderBy('nombres')
            ->get();

        return view('inscripciones.create', compact(
            'grupo',
            'alumnos'
        ));
    }

    public function store(
        Request $request,
        Grupo $grupo,
        InscripcionService $servicio
    ) {
        $datos = $request->validate([
            'alumno_id' => [
                'required',
                'integer',
                'exists:alumnos,id',
            ],
        ], [
            'alumno_id.required' => 'Selecciona un alumno.',
            'alumno_id.integer' => 'El alumno seleccionado no es válido.',
            'alumno_id.exists' => 'El alumno seleccionado no existe.',
        ]);

        $servicio->inscribir(
            (int) $datos['alumno_id'],
            $grupo->id
        );

        return redirect()
            ->route('grupos.show', $grupo)
            ->with('exito', 'Alumno inscrito correctamente.');
    }

    public function baja(
        Grupo $grupo,
        Inscripcion $inscripcion
    ) {
        abort_unless(
            (int) $inscripcion->grupo_id === (int) $grupo->id,
            404
        );

        DB::transaction(function () use ($grupo, $inscripcion) {

            Alumno::lockForUpdate()
                ->findOrFail($inscripcion->alumno_id);

            Grupo::lockForUpdate()
                ->findOrFail($grupo->id);

            $registro = Inscripcion::lockForUpdate()
                ->findOrFail($inscripcion->id);

            abort_unless(
                (int) $registro->grupo_id === (int) $grupo->id,
                404
            );

            if ($registro->estaActiva()) {
                $registro->update([
                    'estatus' => 'Inactiva',
                ]);
            }

        }, 3);

        return redirect()
            ->route('grupos.show', $grupo)
            ->with('exito', 'Inscripción dada de baja correctamente.');
    }
}
