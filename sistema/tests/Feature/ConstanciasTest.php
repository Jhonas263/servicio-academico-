<?php

namespace Tests\Feature;

use App\Models\Alumno;
use App\Models\CicloEscolar;
use App\Models\Grupo;
use App\Models\Inscripcion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConstanciasTest extends TestCase
{
    use RefreshDatabase;

    private function crearUsuario(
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

    private function crearInscripcion(): Inscripcion
    {
        $alumno = Alumno::create([
            'matricula' => 'ALU-TEST-001',
            'nombres' => 'Juan Carlos',
            'apellido_paterno' => 'Perez',
            'apellido_materno' => 'Lopez',
            'fecha_nacimiento' => '2015-05-10',
            'estatus' => 'Activo',
        ]);

        $ciclo = CicloEscolar::create([
            'nombre' => 'Ciclo de prueba',
            'fecha_inicio' => today()->subMonths(3)->toDateString(),
            'fecha_fin' => today()->addMonths(6)->toDateString(),
            'activo' => true,
        ]);

        $grupo = Grupo::create([
            'ciclo_escolar_id' => $ciclo->id,
            'grado' => 3,
            'nombre_grupo' => 'A',
            'capacidad' => 30,
        ]);

        return Inscripcion::create([
            'alumno_id' => $alumno->id,
            'grupo_id' => $grupo->id,
            'fecha_inscripcion' => today()->toDateString(),
            'estatus' => 'Activa',
        ]);
    }

    public function test_invitado_no_puede_acceder(): void
    {
        $this->get(route('constancias.index'))
            ->assertRedirect(route('login'));
    }

    public function test_administrador_puede_consultar_constancias(): void
    {
        $this->crearInscripcion();

        $this->actingAs($this->crearUsuario())
            ->get(route('constancias.index'))
            ->assertOk()
            ->assertSee('ALU-TEST-001');
    }

    public function test_secretaria_puede_consultar_constancias(): void
    {
        $this->crearInscripcion();

        $this->actingAs($this->crearUsuario('secretaria'))
            ->get(route('constancias.index'))
            ->assertOk()
            ->assertSee('ALU-TEST-001');
    }

    public function test_direccion_puede_consultar_constancias(): void
    {
        $this->actingAs($this->crearUsuario('direccion'))
            ->get(route('constancias.index'))
            ->assertOk();
    }

    public function test_buscar_por_matricula(): void
    {
        $this->crearInscripcion();

        $this->actingAs($this->crearUsuario())
            ->get(route('constancias.index', [
                'buscar' => 'ALU-TEST-001',
            ]))
            ->assertOk()
            ->assertSee('ALU-TEST-001');
    }

    public function test_buscar_por_nombre_completo(): void
    {
        $this->crearInscripcion();

        $this->actingAs($this->crearUsuario())
            ->get(route('constancias.index', [
                'buscar' => 'Juan Carlos Perez Lopez',
            ]))
            ->assertOk()
            ->assertSee('ALU-TEST-001');
    }

    public function test_busqueda_sin_resultados(): void
    {
        $this->crearInscripcion();

        $this->actingAs($this->crearUsuario())
            ->get(route('constancias.index', [
                'buscar' => 'Alumno inexistente',
            ]))
            ->assertOk()
            ->assertDontSee('ALU-TEST-001');
    }

    public function test_administrador_puede_ver_constancia(): void
    {
        $inscripcion = $this->crearInscripcion();

        $this->actingAs($this->crearUsuario())
            ->get(route('constancias.show', $inscripcion))
            ->assertOk()
            ->assertSee('ALU-TEST-001')
            ->assertSee('Ciclo de prueba');
    }

    public function test_generar_pdf(): void
    {
        $inscripcion = $this->crearInscripcion();

        $respuesta = $this->actingAs($this->crearUsuario())
            ->get(route('constancias.pdf', $inscripcion));

        $respuesta->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->assertStringStartsWith(
            '%PDF-',
            $respuesta->getContent()
        );

        $this->assertStringContainsString(
            'inline',
            $respuesta->headers->get('Content-Disposition')
        );

        $this->assertStringContainsString(
            'no-store',
            $respuesta->headers->get('Cache-Control')
        );
    }

    public function test_descargar_pdf(): void
    {
        $inscripcion = $this->crearInscripcion();

        $respuesta = $this->actingAs($this->crearUsuario())
            ->get(route('constancias.pdf', [
                'inscripcion' => $inscripcion->id,
                'descargar' => 1,
            ]));

        $respuesta->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->assertStringContainsString(
            'attachment',
            $respuesta->headers->get('Content-Disposition')
        );

        $this->assertStringStartsWith(
            '%PDF-',
            $respuesta->getContent()
        );
    }

    public function test_roles_no_autorizados_no_pueden_acceder(): void
    {
        $inscripcion = $this->crearInscripcion();

        foreach (['docente', 'cajero', 'tutor', 'alumno', 'rh'] as $rol) {
            $this->actingAs($this->crearUsuario($rol));

            $this->get(route('constancias.index'))
                ->assertForbidden();

            $this->get(route('constancias.show', $inscripcion))
                ->assertForbidden();

            $this->get(route('constancias.pdf', $inscripcion))
                ->assertForbidden();
        }
    }

    public function test_usuario_inactivo_no_puede_acceder(): void
    {
        $this->actingAs(
            $this->crearUsuario('administrador', false)
        )->get(route('constancias.index'))
            ->assertRedirect(route('login'));
    }

    public function test_usuario_sin_2fa_no_puede_acceder(): void
    {
        $this->actingAs(
            $this->crearUsuario('administrador', true, false)
        )->get(route('constancias.index'))
            ->assertRedirect(route('two-factor.setup'));
    }

    public function test_alumno_inactivo_no_genera_constancia(): void
    {
        $inscripcion = $this->crearInscripcion();

        $inscripcion->alumno()->update([
            'estatus' => 'Inactivo',
        ]);

        $this->actingAs($this->crearUsuario());

        $this->get(route('constancias.index'))
            ->assertDontSee('ALU-TEST-001');

        $this->get(route('constancias.show', $inscripcion))
            ->assertNotFound();

        $this->get(route('constancias.pdf', $inscripcion))
            ->assertNotFound();
    }

    public function test_inscripcion_inactiva_no_genera_constancia(): void
    {
        $inscripcion = $this->crearInscripcion();

        $inscripcion->update([
            'estatus' => 'Inactiva',
        ]);

        $this->actingAs($this->crearUsuario())
            ->get(route('constancias.pdf', $inscripcion))
            ->assertNotFound();
    }

    public function test_ciclo_inactivo_no_genera_constancia(): void
    {
        $inscripcion = $this->crearInscripcion();

        $inscripcion->grupo->cicloEscolar->update([
            'activo' => false,
        ]);

        $this->actingAs($this->crearUsuario())
            ->get(route('constancias.pdf', $inscripcion))
            ->assertNotFound();
    }

    public function test_ciclo_vencido_no_genera_constancia(): void
    {
        $inscripcion = $this->crearInscripcion();

        $inscripcion->grupo->cicloEscolar->update([
            'fecha_fin' => today()->subDay()->toDateString(),
        ]);

        $this->actingAs($this->crearUsuario())
            ->get(route('constancias.pdf', $inscripcion))
            ->assertNotFound();
    }

    public function test_inscripcion_inexistente_devuelve_404(): void
    {
        $this->actingAs($this->crearUsuario())
            ->get(route('constancias.pdf', [
                'inscripcion' => 999999,
            ]))
            ->assertNotFound();
    }

    public function test_inscripcion_futura_no_genera_constancia(): void
    {
        $inscripcion = $this->crearInscripcion();

        $inscripcion->update([
            'fecha_inscripcion' => today()->addDay()->toDateString(),
        ]);

        $this->actingAs($this->crearUsuario())
            ->get(route('constancias.pdf', $inscripcion))
            ->assertNotFound();
    }
}
