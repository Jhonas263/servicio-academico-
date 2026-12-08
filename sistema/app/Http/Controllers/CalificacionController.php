<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Calificacion;
use App\Models\Inscripcion;
use Illuminate\Http\Request;
use App\Services\InscripcionService;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use App\Models\Grupo;

class CalificacionController extends Controller
{
    public function index(Request $request)
    {
        $asignaciones = DB::table('grupo_materias')
            ->join('grupos', 'grupo_materias.grupo_id', '=', 'grupos.id')
            ->join('materias', 'grupo_materias.materia_id', '=', 'materias.id')
            ->leftJoin('docentes', 'grupo_materias.docente_id', '=', 'docentes.id')
            ->select(
                'grupo_materias.id as grupo_materia_id',
                'grupos.id as grupo_id',
                'grupos.grado',
                'grupos.nombre_grupo',
                'materias.clave',
                'materias.nombre as materia_nombre',
                'docentes.nombres as docente_nombre',
                'docentes.apellidos as docente_apellidos'
            )
            ->get();

        $seleccionadaId = $request->input('grupo_materia_id', $asignaciones->first()?->grupo_materia_id);
        $asignacionActual = $asignaciones->firstWhere('grupo_materia_id', $seleccionadaId);

        $alumnosInscritos = collect();
        $alumnosDisponibles = collect();

        if ($asignacionActual) {
            $inscripciones = Inscripcion::with('alumno')
                ->where('grupo_id', $asignacionActual->grupo_id)
                ->where('estatus', 'Activa')
                ->get();

            // Alumnos activos que aún no están inscritos en este grupo

if ($request->user()->rol === 'administrador') {

    $grupo = Grupo::with('cicloEscolar')
        ->findOrFail($asignacionActual->grupo_id);

    if (
        $grupo->cicloEscolar->estaVigente()
        && $grupo->tieneCupo()
    ) {
        $alumnosDisponibles = Alumno::where('estatus', 'Activo')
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
                        ->get();
                 }
            }
            $alumnosInscritos = $inscripciones->map(function ($inscripcion) use ($asignacionActual) {
                $notas = Calificacion::where('inscripcion_id', $inscripcion->id)
                    ->where('grupo_materia_id', $asignacionActual->grupo_materia_id)
                    ->get()
                    ->keyBy('periodo');

                $p1 = $notas->get('Parcial 1')?->calificacion;
                $p2 = $notas->get('Parcial 2')?->calificacion;
                $final = $notas->get('Final')?->calificacion;

                $valores = array_filter([$p1, $p2, $final], fn($v) => $v !== null);
                $promedio = count($valores) > 0 ? round(array_sum($valores) / count($valores), 2) : null;

                return (object) [
                    'inscripcion_id' => $inscripcion->id,
                    'alumno' => $inscripcion->alumno,
                    'p1' => $p1,
                    'p2' => $p2,
                    'final' => $final,
                    'observaciones' => $notas->get('Final')?->observaciones ?? $notas->get('Parcial 2')?->observaciones ?? $notas->get('Parcial 1')?->observaciones,
                    'promedio' => $promedio,
                    'estatus_academico' => $promedio === null ? 'Sin evaluar' : ($promedio >= 7.0 ? 'Aprobado' : 'Reprobado'),
                ];
            });
        }

        return view('calificaciones', compact('asignaciones', 'asignacionActual', 'alumnosInscritos', 'alumnosDisponibles'));
    }


public function store(Request $request)
{
    $datos = $request->validate([
        'grupo_materia_id' => 'required|integer|exists:grupo_materias,id',
        'notas' => 'required|array',
        'notas.*' => 'required|array',
        'notas.*.p1' => 'nullable|numeric|min:0|max:10',
        'notas.*.p2' => 'nullable|numeric|min:0|max:10',
        'notas.*.final' => 'nullable|numeric|min:0|max:10',
        'notas.*.observaciones' => 'nullable|string|max:500',
    ]);

    $grupoMateriaId = $datos['grupo_materia_id'];

    DB::transaction(function () use ($datos, $grupoMateriaId) {

        $asignacion = DB::table('grupo_materias')
            ->where('id', $grupoMateriaId)
            ->lockForUpdate()
            ->first();

        abort_unless($asignacion, 404);

        foreach ($datos['notas'] as $inscripcionId => $nota) {

            if (!ctype_digit((string) $inscripcionId)) {
                throw ValidationException::withMessages([
                    'notas' => 'Identificador de inscripción no válido.',
                ]);
            }

            $inscripcion = Inscripcion::where('id', $inscripcionId)
                ->where('grupo_id', $asignacion->grupo_id)
                ->where('estatus', 'Activa')
                ->lockForUpdate()
                ->first();

            if (!$inscripcion) {
                throw ValidationException::withMessages([
                    'notas' => 'Una inscripción no pertenece al grupo o está inactiva.',
                ]);
            }

            foreach ([
                'p1' => 'Parcial 1',
                'p2' => 'Parcial 2',
                'final' => 'Final',
            ] as $campo => $periodo) {

                if (isset($nota[$campo]) && $nota[$campo] !== '') {

                    Calificacion::updateOrCreate(
                        [
                            'inscripcion_id' => $inscripcion->id,
                            'grupo_materia_id' => $grupoMateriaId,
                            'periodo' => $periodo,
                        ],
                        [
                            'calificacion' => $nota[$campo],
                            'observaciones' => $nota['observaciones'] ?? null,
                        ]
                    );

                }
            }
        }

    }, 3);

    return redirect()
        ->route('calificaciones', [
            'grupo_materia_id' => $grupoMateriaId,
        ])
        ->with(
            'exito',
            'Calificaciones guardadas y promedios actualizados correctamente.'
        );
}


    // Inscripción rápida de alumno al grupo desde la vista de calificaciones

public function inscribirRapido(
    Request $request,
    InscripcionService $servicio
) {
    $datos = $request->validate([
        'alumno_id' => 'required|integer|exists:alumnos,id',
        'grupo_id' => 'required|integer|exists:grupos,id',
        'grupo_materia_id' => 'required|integer|exists:grupo_materias,id',
    ]);

    $asignacion = DB::table('grupo_materias')
        ->where('id', $datos['grupo_materia_id'])
        ->first();

    if ((int) $asignacion->grupo_id !== (int) $datos['grupo_id']) {
        throw ValidationException::withMessages([
            'grupo_id' => 'La materia no pertenece al grupo seleccionado.',
        ]);
    }

    $servicio->inscribir(
        (int) $datos['alumno_id'],
        (int) $asignacion->grupo_id
    );

    return redirect()
        ->route('calificaciones', [
            'grupo_materia_id' => $asignacion->id,
        ])
        ->with('exito', 'Alumno inscrito al grupo correctamente.');
}

}
