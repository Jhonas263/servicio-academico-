<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GestionUsuariosTest extends TestCase
{
    use RefreshDatabase;

    private function crearUsuario(
        string $rol,
        bool $activo = true,
        bool $dosFactores = true
    ): User {
        return User::factory()->create([
            'rol' => $rol,
            'activo' => $activo,
            'two_factor_secret' => $dosFactores
                ? 'secreto-demo'
                : null,
            'two_factor_confirmed_at' => $dosFactores
                ? now()
                : null,
        ]);
    }

    private function autenticar(User $usuario): void
    {
        $this->actingAs($usuario);

        $this->withSession([
            'auth.password_confirmed_at' => time(),
        ]);
    }

    private function datosUsuario(string $rol): array
    {
        return [
            'name' => 'Usuario de prueba',
            'email' => fake()->unique()->safeEmail(),
            'rol' => $rol,
            'password' => 'PruebaSegura2026*',
            'password_confirmation' => 'PruebaSegura2026*',
        ];
    }

    public function test_superadministrador_puede_crear_administrador(): void
    {
        $root = $this->crearUsuario('superadministrador');

        $this->autenticar($root);

        $datos = $this->datosUsuario('administrador');

        $this->post(route('usuarios.store'), $datos)
            ->assertRedirect(route('usuarios.index'));

        $this->assertDatabaseHas('users', [
            'email' => $datos['email'],
            'rol' => 'administrador',
            'activo' => true,
        ]);
    }

    public function test_superadministrador_puede_desactivar_administrador(): void
    {
        $root = $this->crearUsuario('superadministrador');
        $admin = $this->crearUsuario('administrador');

        $this->autenticar($root);

        $this->patch(route('usuarios.estado', $admin))
            ->assertRedirect(route('usuarios.index'));

        $this->assertFalse($admin->fresh()->activo);
    }

    public function test_superadministrador_puede_reactivar_administrador(): void
    {
        $root = $this->crearUsuario('superadministrador');
        $admin = $this->crearUsuario('administrador', false);

        $this->autenticar($root);

        $this->patch(route('usuarios.estado', $admin))
            ->assertRedirect(route('usuarios.index'));

        $this->assertTrue($admin->fresh()->activo);
    }

    public function test_administrador_puede_crear_docente(): void
    {
        $admin = $this->crearUsuario('administrador');

        $this->autenticar($admin);

        $datos = $this->datosUsuario('docente');

        $this->post(route('usuarios.store'), $datos)
            ->assertRedirect(route('usuarios.index'));

        $this->assertDatabaseHas('users', [
            'email' => $datos['email'],
            'rol' => 'docente',
        ]);
    }

    public function test_administrador_no_puede_crear_otro_administrador(): void
    {
        $admin = $this->crearUsuario('administrador');

        $this->autenticar($admin);

        $datos = $this->datosUsuario('administrador');

        $this->post(route('usuarios.store'), $datos)
            ->assertSessionHasErrors('rol');

        $this->assertDatabaseMissing('users', [
            'email' => $datos['email'],
        ]);
    }

    public function test_administrador_no_puede_crear_superadministrador(): void
    {
        $admin = $this->crearUsuario('administrador');

        $this->autenticar($admin);

        $datos = $this->datosUsuario('superadministrador');

        $this->post(route('usuarios.store'), $datos)
            ->assertSessionHasErrors('rol');

        $this->assertDatabaseMissing('users', [
            'email' => $datos['email'],
        ]);
    }

    public function test_root_no_puede_crear_otro_root_desde_web(): void
    {
        $root = $this->crearUsuario('superadministrador');

        $this->autenticar($root);

        $datos = $this->datosUsuario('superadministrador');

        $this->post(route('usuarios.store'), $datos)
            ->assertSessionHasErrors('rol');

        $this->assertDatabaseMissing('users', [
            'email' => $datos['email'],
        ]);
    }

    public function test_administrador_no_puede_editar_otro_administrador(): void
    {
        $admin = $this->crearUsuario('administrador');
        $otro = $this->crearUsuario('administrador');

        $this->autenticar($admin);

        $this->get(route('usuarios.edit', $otro))
            ->assertForbidden();

        $this->put(route('usuarios.update', $otro), [
            'name' => 'Nombre modificado',
            'email' => $otro->email,
            'rol' => 'docente',
        ])->assertForbidden();

        $this->assertSame(
            'administrador',
            $otro->fresh()->rol
        );
    }

    public function test_administrador_no_puede_desactivar_otro_administrador(): void
    {
        $admin = $this->crearUsuario('administrador');
        $otro = $this->crearUsuario('administrador');

        $this->autenticar($admin);

        $this->patch(route('usuarios.estado', $otro))
            ->assertForbidden();

        $this->assertTrue($otro->fresh()->activo);
    }

    public function test_administrador_no_puede_editar_root(): void
    {
        $admin = $this->crearUsuario('administrador');
        $root = $this->crearUsuario('superadministrador');

        $this->autenticar($admin);

        $this->get(route('usuarios.edit', $root))
            ->assertForbidden();

        $this->put(route('usuarios.update', $root), [
            'name' => 'Root modificado',
            'email' => $root->email,
            'rol' => 'docente',
        ])->assertForbidden();

        $this->assertSame(
            'superadministrador',
            $root->fresh()->rol
        );
    }

    public function test_administrador_no_puede_desactivar_root(): void
    {
        $admin = $this->crearUsuario('administrador');
        $root = $this->crearUsuario('superadministrador');

        $this->autenticar($admin);

        $this->patch(route('usuarios.estado', $root))
            ->assertForbidden();

        $this->assertTrue($root->fresh()->activo);
    }

    public function test_administrador_no_puede_elevar_su_propio_rol(): void
    {
        $admin = $this->crearUsuario('administrador');

        $this->autenticar($admin);

        $this->put(route('usuarios.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'rol' => 'superadministrador',
        ])->assertSessionHasErrors('rol');

        $this->assertSame(
            'administrador',
            $admin->fresh()->rol
        );
    }

    public function test_docente_no_puede_acceder_a_usuarios(): void
    {
        $docente = $this->crearUsuario('docente');

        $this->autenticar($docente);

        $this->get(route('usuarios.index'))
            ->assertForbidden();

        $this->post(
            route('usuarios.store'),
            $this->datosUsuario('administrador')
        )->assertForbidden();
    }

    public function test_usuario_inactivo_no_puede_acceder(): void
    {
        $admin = $this->crearUsuario(
            'administrador',
            false
        );

        $this->autenticar($admin);

        $this->get(route('usuarios.index'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_usuario_sin_2fa_no_puede_acceder(): void
    {
        $admin = $this->crearUsuario(
            'administrador',
            true,
            false
        );

        $this->autenticar($admin);

        $this->get(route('usuarios.index'))
            ->assertRedirect(route('two-factor.setup'));
    }
    public function test_desactivar_usuario_elimina_sus_sesiones(): void
    {
    $root = $this->crearUsuario('superadministrador');
    $admin = $this->crearUsuario('administrador');

    $this->autenticar($root);

    $tokenAnterior = $admin->remember_token;

    DB::table('sessions')->insert([
        'id' => 'sesion-admin-prueba',
        'user_id' => $admin->id,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'PHPUnit',
        'payload' => base64_encode('prueba'),
        'last_activity' => time(),
    ]);

    $this->assertDatabaseHas('sessions', [
        'user_id' => $admin->id,
    ]);

    $this->patch(route('usuarios.estado', $admin))
        ->assertRedirect(route('usuarios.index'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas(
            'status',
            'Estado del usuario actualizado.'
        );

    $admin->refresh();

    $this->assertFalse($admin->activo);

    $this->assertNotSame(
        $tokenAnterior,
        $admin->remember_token
    );

    $this->assertDatabaseMissing('sessions', [
        'user_id' => $admin->id,
    ]);
    }

public function test_cambiar_rol_revoca_las_sesiones(): void
{
    $root = $this->crearUsuario('superadministrador');
    $admin = $this->crearUsuario('administrador');

    $this->autenticar($root);

    $tokenAnterior = $admin->remember_token;

    DB::table('sessions')->insert([
        'id' => 'sesion-cambio-rol',
        'user_id' => $admin->id,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'PHPUnit',
        'payload' => base64_encode('prueba'),
        'last_activity' => time(),
    ]);

    $this->assertDatabaseHas('sessions', [
        'user_id' => $admin->id,
    ]);

    $this->put(route('usuarios.update', $admin), [
        'name' => $admin->name,
        'email' => $admin->email,
        'rol' => 'docente',
    ])
        ->assertRedirect(route('usuarios.index'))
        ->assertSessionHasNoErrors();

    $admin->refresh();

    $this->assertSame('docente', $admin->rol);

    $this->assertNotSame(
        $tokenAnterior,
        $admin->remember_token
    );

    $this->assertDatabaseMissing('sessions', [
        'user_id' => $admin->id,
    ]);
}}