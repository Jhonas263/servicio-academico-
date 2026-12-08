<?php

namespace App\Services;

use App\Models\Alumno;
use App\Models\Grupo;
use App\Models\CicloEscolar;
use App\Models\Inscripcion;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InscripcionService
{
    public function inscribir(
        int $alumnoId,
        int $grupoId
    ): Inscripcion {

        return DB::transaction(function () use ($alumnoId, $grupoId) {

            $alumno = Alumno::lockForUpdate()
                ->findOrFail($alumnoId);

            $grupo = Grupo::lockForUpdate()
                ->findOrFail($grupoId);

            $ciclo = CicloEscolar::lockForUpdate()
                ->findOrFail($grupo->ciclo_escolar_id);

            // Validar estado del alumno.

            if ($alumno->estatus !== 'Activo') {
                throw ValidationException::withMessages([
                    'alumno_id' => 'El alumno no se encuentra activo.',
                ]);
            }

            // Validar vigencia del ciclo escolar.

            if (!$ciclo->estaVigente()) {
                throw ValidationException::withMessages([
                    'grupo_id' => 'El ciclo escolar del grupo no está vigente.',
                ]);
            }

            // Evitar inscripciones duplicadas en el mismo ciclo.

            $inscripcionExistente = Inscripcion::where(
                'alumno_id',
                $alumno->id
            )
                ->where('estatus', 'Activa')
                ->whereHas('grupo', function ($query) use ($ciclo) {
                    $query->where('ciclo_escolar_id', $ciclo->id);
                })
                ->lockForUpdate()
                ->first();

            if ($inscripcionExistente) {
                throw ValidationException::withMessages([
                    'alumno_id' => 'El alumno ya tiene una inscripción activa en este ciclo escolar.',
                ]);
            }

            // Validar capacidad del grupo.

            $ocupados = $grupo->inscripcionesActivas()->count();

            if (
                $grupo->capacidad !== null
                && $ocupados >= $grupo->capacidad
            ) {
                throw ValidationException::withMessages([
                    'grupo_id' => 'El grupo seleccionado no tiene lugares disponibles.',
                ]);
            }

            // Conservar registros anteriores del mismo grupo.

            $anterior = Inscripcion::where('alumno_id', $alumno->id)
                ->where('grupo_id', $grupo->id)
                ->lockForUpdate()
                ->first();

            if ($anterior) {
                throw ValidationException::withMessages([
                    'alumno_id' => 'El alumno tiene una inscripción anterior en este grupo. Se requiere revisar su historial antes de reactivarla.',
                ]);
            }

            // Registrar inscripción.

            return Inscripcion::create([
                'alumno_id' => $alumno->id,
                'grupo_id' => $grupo->id,
                'fecha_inscripcion' => today()->toDateString(),
                'estatus' => 'Activa',
            ]);

        }, 3);
    }
}
