<?php

namespace App\Http\Controllers;

use App\Models\Calificacion;
use App\Models\Inscripcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CalificacionController extends Controller
{
    public function index(Request $request)
    {
        // Obtener todas las asignaciones de Grupo + Materia + Docente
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

        // Seleccionar la primera asignación por defecto si el usuario no eligió una
        $seleccionadaId = $request->input('grupo_materia_id', $asignaciones->first()?->grupo_materia_id);
        $asignacionActual = $asignaciones->firstWhere('grupo_materia_id', $seleccionadaId);

        $alumnosInscritos = collect();

        if ($asignacionActual) {
            // Traer alumnos inscritos en ese grupo con sus calificaciones de esta materia
            $inscripciones = Inscripcion::with('alumno')
                ->where('grupo_id', $asignacionActual->grupo_id)
                ->where('estatus', 'Activa')
                ->get();

            $alumnosInscritos = $inscripciones->map(function ($inscripcion) use ($asignacionActual) {
                $notas = Calificacion::where('inscripcion_id', $inscripcion->id)
                    ->where('grupo_materia_id', $asignacionActual->grupo_materia_id)
                    ->get()
                    ->keyBy('periodo');

                $p1 = $notas->get('Parcial 1')?->calificacion;
                $p2 = $notas->get('Parcial 2')?->calificacion;
                $final = $notas->get('Final')?->calificacion;

                // Calcular promedio de las notas capturadas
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

        return view('calificaciones', compact('asignaciones', 'asignacionActual', 'alumnosInscritos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'grupo_materia_id' => 'required|exists:grupo_materias,id',
            'notas' => 'required|array',
            'notas.*.p1' => 'nullable|numeric|min:0|max:10',
            'notas.*.p2' => 'nullable|numeric|min:0|max:10',
            'notas.*.final' => 'nullable|numeric|min:0|max:10',
            'notas.*.observaciones' => 'nullable|string|max:500',
        ]);

        $grupoMateriaId = $request->grupo_materia_id;

        foreach ($request->notas as $inscripcionId => $datos) {
            foreach (['p1' => 'Parcial 1', 'p2' => 'Parcial 2', 'final' => 'Final'] as $campo => $periodo) {
                if (isset($datos[$campo]) && $datos[$campo] !== '') {
                    Calificacion::updateOrCreate(
                        [
                            'inscripcion_id' => $inscripcionId,
                            'grupo_materia_id' => $grupoMateriaId,
                            'periodo' => $periodo,
                        ],
                        [
                            'calificacion' => $datos[$campo],
                            'observaciones' => $datos['observaciones'] ?? null,
                        ]
                    );
                }
            }
        }

        return redirect()->route('calificaciones', ['grupo_materia_id' => $grupoMateriaId])
            ->with('exito', 'Calificaciones guardadas y promedios actualizados correctamente.');
    }
}
