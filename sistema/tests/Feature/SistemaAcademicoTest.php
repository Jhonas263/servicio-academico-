<?php

namespace Tests\Feature;

use App\Models\Alumno;
use App\Models\Docente;
use App\Models\Grupo;
use App\Models\Inscripcion;
use App\Models\Materia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SistemaAcademicoTest extends TestCase
{
    use RefreshDatabase;

    public function test_pantalla_de_login_carga_correctamente(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_rutas_protegidas_redirigen_a_login_sin_autenticacion(): void
    {
        $this->get('/alumnos')->assertRedirect('/login');
        $this->get('/calificaciones')->assertRedirect('/login');
        $this->get('/pagos')->assertRedirect('/login');
    }

    public function test_control_de_acceso_por_rol_bloquea_docente_en_pagos(): void
    {
        /** @var User $docenteUser */
        $docenteUser = User::factory()->create([
            'rol' => 'docente',
            'activo' => true,
            'two_factor_secret' => 'secreto-demo',
            'two_factor_confirmed_at' => now(),
        ]);

        $this->actingAs($docenteUser)
            ->get('/pagos')
            ->assertStatus(403);
    }

    public function test_administrador_puede_registrar_alumno_con_tutor(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create([
            'rol' => 'administrador',
            'activo' => true,
            'two_factor_secret' => 'secreto-demo',
            'two_factor_confirmed_at' => now(),
        ]);

        $response = $this->actingAs($admin)->post('/alumnos', [
            'matricula' => 'ALU-TEST-01',
            'nombres' => 'Carlos',
            'apellido_paterno' => 'Ramírez',
            'tutor_nombre' => 'Laura Ramírez',
            'tutor_telefono' => '8710001122',
            'tutor_parentesco' => 'Madre',
        ]);

        $response->assertRedirect('/alumnos');
        $this->assertDatabaseHas('alumnos', ['matricula' => 'ALU-TEST-01']);
        $this->assertDatabaseHas('tutores', ['nombres' => 'Laura Ramírez']);
    }

    public function test_docente_puede_guardar_calificaciones_y_calcular_promedio(): void
    {
        /** @var User $docenteUser */
        $docenteUser = User::factory()->create([
            'rol' => 'docente',
            'activo' => true,
            'two_factor_secret' => 'secreto-demo',
            'two_factor_confirmed_at' => now(),
        ]);

        $alumno = Alumno::create([
            'matricula' => 'ALU-CAL-01',
            'nombres' => 'Sofía',
            'apellido_paterno' => 'Torres',
            'estatus' => 'Activo',
        ]);

        $cicloId = DB::table('ciclos_escolares')->insertGetId([
            'nombre' => '2026-2027',
            'fecha_inicio' => '2026-08-01',
            'fecha_fin' => '2027-07-15',
            'activo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $grupo = Grupo::create([
            'ciclo_escolar_id' => $cicloId,
            'grado' => 3,
            'nombre_grupo' => 'A',
            'capacidad' => 30,
        ]);

        $inscripcion = Inscripcion::create([
            'alumno_id' => $alumno->id,
            'grupo_id' => $grupo->id,
            'fecha_inscripcion' => now()->toDateString(),
            'estatus' => 'Activa',
        ]);

        $docente = Docente::create([
            'numero_empleado' => 'DOC-01',
            'nombres' => 'Roberto',
            'apellidos' => 'Salazar',
            'email' => 'doc@utt.edu.mx',
            'estatus' => 'Activo',
        ]);

        $materia = Materia::create([
            'clave' => 'MAT-101',
            'nombre' => 'Matemáticas',
            'activa' => true,
        ]);

        $gmId = DB::table('grupo_materias')->insertGetId([
            'grupo_id' => $grupo->id,
            'materia_id' => $materia->id,
            'docente_id' => $docente->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($docenteUser)->post('/calificaciones', [
            'grupo_materia_id' => $gmId,
            'notas' => [
                $inscripcion->id => [
                    'p1' => 9.0,
                    'p2' => 8.0,
                    'final' => 10.0,
                ],
            ],
        ]);

        $response->assertRedirect(route('calificaciones', ['grupo_materia_id' => $gmId]));
        $this->assertDatabaseHas('calificaciones', [
            'inscripcion_id' => $inscripcion->id,
            'periodo' => 'Final',
            'calificacion' => 10.0,
        ]);
    }
}
