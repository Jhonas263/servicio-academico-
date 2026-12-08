<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Alumno;
use App\Models\Grupo;
use App\Models\CicloEscolar;
use App\Models\Inscripcion;
use App\Services\InscripcionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;
use Tests\TestCase;

class GestionAcademicaTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(
        string $rol = 'administrador',
        bool $activo = true,
        bool $dosFactores = true
    ): User {
        return User::factory()->create([
            'rol' => $rol,
            'activo' => $activo,
            'two_factor_secret' => $dosFactores
                ? encrypt('secreto-prueba')
                : null,
            'two_factor_confirmed_at' => $dosFactores
                ? now()
                : null,
        ]);
    }

    private function ciclo(array $datos = []): CicloEscolar
    {
        return CicloEscolar::create(array_merge([
            'nombre' => '2026-2027',
            'fecha_inicio' => today()->subMonths(3),
            'fecha_fin' => today()->addMonths(6),
            'activo' => true,
        ], $datos));
    }

    private function grupo(array $datos = []): Grupo
    {
        return Grupo::create(array_merge([
            'ciclo_escolar_id' => $this->ciclo()->id,
            'grado' => 3,
            'nombre_grupo' => 'A',
            'capacidad' => 30,
        ], $datos));
    }

    private function alumno(array $datos = []): Alumno
    {
        return Alumno::create(array_merge([
            'matricula' => fake()->unique()->numerify('ALU########'),
            'nombres' => 'Alumno de prueba',
            'apellido_paterno' => 'Perez',
            'apellido_materno' => 'Lopez',
            'fecha_nacimiento' => '2015-05-10',
            'estatus' => 'Activo',
        ], $datos));
    }

    public function test_invitado_no_puede_consultar_grupos(): void
    {
        $this->get(route('grupos'))
            ->assertRedirect(route('login'));
    }

    public function test_administrador_puede_consultar_ciclos(): void
    {
        $this->actingAs($this->usuario())
            ->get(route('ciclos.index'))
            ->assertOk();
    }

    public function test_secretaria_puede_consultar_ciclos(): void
    {
        $this->actingAs($this->usuario('secretaria'))
            ->get(route('ciclos.index'))
            ->assertOk();
    }

    public function test_secretaria_no_puede_crear_ciclos(): void
    {
        $this->actingAs($this->usuario('secretaria'))
            ->get(route('ciclos.create'))
            ->assertForbidden();
    }

    public function test_administrador_puede_registrar_ciclo(): void
    {
        $this->actingAs($this->usuario())
            ->post(route('ciclos.store'), [
                'nombre' => '2027-2028',
                'fecha_inicio' => today()->addYear()->toDateString(),
                'fecha_fin' => today()->addYears(2)->toDateString(),
                'activo' => 1,
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('ciclos_escolares', [
            'nombre' => '2027-2028',
        ]);
    }

    public function test_rechazar_ciclo_duplicado(): void
    {
        $this->ciclo();

        $this->actingAs($this->usuario())
            ->post(route('ciclos.store'), [
                'nombre' => '2026-2027',
                'fecha_inicio' => today()->toDateString(),
                'fecha_fin' => today()->addYear()->toDateString(),
                'activo' => 1,
            ])
            ->assertSessionHasErrors('nombre');
    }

    public function test_rechazar_fechas_invalidas(): void
    {
        $this->actingAs($this->usuario())
            ->post(route('ciclos.store'), [
                'nombre' => 'Ciclo incorrecto',
                'fecha_inicio' => today()->addYear()->toDateString(),
                'fecha_fin' => today()->toDateString(),
                'activo' => 1,
            ])
            ->assertSessionHasErrors('fecha_fin');
    }

    public function test_administrador_puede_registrar_grupo(): void
    {
        $ciclo = $this->ciclo();

        $this->actingAs($this->usuario())
            ->post(route('grupos.store'), [
                'ciclo_escolar_id' => $ciclo->id,
                'grado' => 4,
                'nombre_grupo' => 'D',
                'capacidad' => 30,
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('grupos', [
            'ciclo_escolar_id' => $ciclo->id,
            'grado' => 4,
            'nombre_grupo' => 'D',
        ]);
    }

    public function test_secretaria_puede_consultar_grupos(): void
    {
        $this->actingAs($this->usuario('secretaria'))
            ->get(route('grupos'))
            ->assertOk();
    }

    public function test_docente_no_puede_gestionar_grupos(): void
    {
        $this->actingAs($this->usuario('docente'))
            ->get(route('grupos'))
            ->assertForbidden();
    }

    public function test_administrador_puede_inscribir_alumno(): void
    {
        $grupo = $this->grupo();
        $alumno = $this->alumno();

        $this->actingAs($this->usuario())
            ->post(route('inscripciones.store', $grupo), [
                'alumno_id' => $alumno->id,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('grupos.show', $grupo));

        $this->assertDatabaseHas('inscripciones', [
            'alumno_id' => $alumno->id,
            'grupo_id' => $grupo->id,
            'estatus' => 'Activa',
        ]);
    }

    public function test_secretaria_puede_inscribir_alumno(): void
    {
        $grupo = $this->grupo();
        $alumno = $this->alumno();

        $this->actingAs($this->usuario('secretaria'))
            ->post(route('inscripciones.store', $grupo), [
                'alumno_id' => $alumno->id,
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('inscripciones', [
            'alumno_id' => $alumno->id,
            'grupo_id' => $grupo->id,
        ]);
    }

    public function test_rechazar_alumno_inactivo(): void
    {
        $grupo = $this->grupo();
        $alumno = $this->alumno(['estatus' => 'Inactivo']);

        $this->expectException(ValidationException::class);

        app(InscripcionService::class)
            ->inscribir($alumno->id, $grupo->id);
    }

    public function test_rechazar_ciclo_vencido(): void
    {
        $grupo = $this->grupo();
        $alumno = $this->alumno();

        $grupo->cicloEscolar->update([
            'fecha_inicio' => today()->subYear(),
            'fecha_fin' => today()->subDay(),
        ]);

        $this->expectException(ValidationException::class);

        app(InscripcionService::class)
            ->inscribir($alumno->id, $grupo->id);
    }

    public function test_rechazar_grupo_lleno(): void
    {
        $grupo = $this->grupo(['capacidad' => 1]);
        $servicio = app(InscripcionService::class);

        $servicio->inscribir(
            $this->alumno()->id,
            $grupo->id
        );

        $this->expectException(ValidationException::class);

        $servicio->inscribir(
            $this->alumno()->id,
            $grupo->id
        );
    }

    public function test_rechazar_inscripcion_duplicada(): void
    {
        $grupo = $this->grupo();
        $alumno = $this->alumno();
        $servicio = app(InscripcionService::class);

        $servicio->inscribir($alumno->id, $grupo->id);

        $this->expectException(ValidationException::class);

        $servicio->inscribir($alumno->id, $grupo->id);
    }

    public function test_rechazar_dos_grupos_del_mismo_ciclo(): void
    {
        $grupo = $this->grupo();
        $alumno = $this->alumno();

        $otroGrupo = Grupo::create([
            'ciclo_escolar_id' => $grupo->ciclo_escolar_id,
            'grado' => 4,
            'nombre_grupo' => 'B',
            'capacidad' => 30,
        ]);

        $servicio = app(InscripcionService::class);

        $servicio->inscribir($alumno->id, $grupo->id);

        $this->expectException(ValidationException::class);

        $servicio->inscribir($alumno->id, $otroGrupo->id);
    }

    public function test_baja_conserva_historial(): void
    {
        $grupo = $this->grupo();
        $alumno = $this->alumno();

        $inscripcion = app(InscripcionService::class)
            ->inscribir($alumno->id, $grupo->id);

        $this->actingAs($this->usuario())
            ->patch(route('inscripciones.baja', [
                $grupo,
                $inscripcion,
            ]))
            ->assertRedirect(route('grupos.show', $grupo));

        $this->assertDatabaseHas('inscripciones', [
            'id' => $inscripcion->id,
            'estatus' => 'Inactiva',
        ]);

        $this->assertDatabaseHas('alumnos', [
            'id' => $alumno->id,
            'estatus' => 'Activo',
        ]);

        $this->assertSame(
            0,
            $grupo->inscripcionesActivas()->count()
        );
    }

    public function test_roles_no_autorizados_no_pueden_inscribir(): void
    {
        $grupo = $this->grupo();
        $alumno = $this->alumno();

        foreach ([
            'docente',
            'cajero',
            'tutor',
            'alumno',
            'direccion',
            'rh',
        ] as $rol) {

            $this->actingAs($this->usuario($rol))
                ->post(route('inscripciones.store', $grupo), [
                    'alumno_id' => $alumno->id,
                ])
                ->assertForbidden();
        }

        $this->assertDatabaseCount('inscripciones', 0);
    }

    public function test_usuario_sin_2fa_no_puede_inscribir(): void
    {
        $grupo = $this->grupo();
        $alumno = $this->alumno();

        $this->actingAs(
            $this->usuario('administrador', true, false)
        )
            ->post(route('inscripciones.store', $grupo), [
                'alumno_id' => $alumno->id,
            ])
            ->assertRedirect('/configurar-2fa');

        $this->assertDatabaseCount('inscripciones', 0);
    }

    public function test_docente_no_puede_inscribir_desde_calificaciones(): void
    {
        $this->actingAs($this->usuario('docente'))
            ->post(route('calificaciones.inscribir'))
            ->assertForbidden();
    }

    public function test_indice_unico_impide_inscripciones_duplicadas(): void
    {
        $grupo = $this->grupo();
        $alumno = $this->alumno();

        $datos = [
            'alumno_id' => $alumno->id,
            'grupo_id' => $grupo->id,
            'fecha_inscripcion' => today()->toDateString(),
            'estatus' => 'Activa',
        ];

        Inscripcion::create($datos);

        $this->expectException(QueryException::class);

        Inscripcion::create($datos);
    }
}
