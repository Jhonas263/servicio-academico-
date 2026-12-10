<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SeguridadPasswordTest extends TestCase
{
    use RefreshDatabase;

    private const CLAVE_ACTUAL = 'PruebaLocal2026*';
    private const CLAVE_NUEVA = 'Seguridad2026*';

    private function crearUsuario(bool $con2FA = false): User
    {
        return User::factory()->create([
            'rol' => 'administrador',
            'activo' => true,
            'password' => Hash::make(self::CLAVE_ACTUAL),
            'two_factor_secret' => $con2FA
                ? encrypt('secreto-demo')
                : null,
            'two_factor_confirmed_at' => $con2FA
                ? now()
                : null,
        ]);
    }

    public function test_formulario_recuperacion_disponible(): void
    {
        $this->get('/forgot-password')
            ->assertOk();
    }

    public function test_login_contiene_enlace_recuperacion(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee(route('password.request'));
    }

    public function test_envia_notificacion_recuperacion(): void
    {
        Notification::fake();

        $user = $this->crearUsuario();

        $this->post('/forgot-password', [
            'email' => $user->email,
        ])->assertSessionHasNoErrors();

        Notification::assertSentTo(
            $user,
            ResetPassword::class
        );
    }

    public function test_formulario_restablecimiento_disponible(): void
    {
        $user = $this->crearUsuario();

        $token = Password::broker()->createToken($user);

        $this->get(route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]))->assertOk();
    }

    public function test_restablece_password_con_token_valido(): void
    {
        $user = $this->crearUsuario();

        $token = Password::broker()->createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => self::CLAVE_NUEVA,
            'password_confirmation' => self::CLAVE_NUEVA,
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check(
            self::CLAVE_NUEVA,
            $user->fresh()->password
        ));

        $this->assertFalse(Hash::check(
            self::CLAVE_ACTUAL,
            $user->fresh()->password
        ));

        $this->assertDatabaseMissing(
            'password_reset_tokens',
            ['email' => $user->email]
        );
    }

    public function test_rechaza_token_invalido(): void
    {
        $user = $this->crearUsuario();

        $this->post('/reset-password', [
            'token' => 'token-invalido',
            'email' => $user->email,
            'password' => self::CLAVE_NUEVA,
            'password_confirmation' => self::CLAVE_NUEVA,
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check(
            self::CLAVE_ACTUAL,
            $user->fresh()->password
        ));
    }

    public function test_token_no_puede_reutilizarse(): void
    {
        $user = $this->crearUsuario();

        $token = Password::broker()->createToken($user);

        $datos = [
            'token' => $token,
            'email' => $user->email,
            'password' => self::CLAVE_NUEVA,
            'password_confirmation' => self::CLAVE_NUEVA,
        ];

        $this->post('/reset-password', $datos)
            ->assertSessionHasNoErrors();

        $this->post('/reset-password', $datos)
            ->assertSessionHasErrors('email');
    }

    public static function passwordsDebiles(): array
    {
        return [
            'longitud insuficiente' => ['Ab1*'],
            'sin mayusculas' => ['password123*'],
            'sin minusculas' => ['PASSWORD123*'],
            'sin numeros' => ['Password***'],
            'sin simbolos' => ['Password123'],
        ];
    }

    #[DataProvider('passwordsDebiles')]
    public function test_restablecimiento_rechaza_password_debil(
        string $password
    ): void {
        $user = $this->crearUsuario();

        $token = Password::broker()->createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check(
            self::CLAVE_ACTUAL,
            $user->fresh()->password
        ));
    }

    public function test_rechaza_confirmacion_diferente(): void
    {
        $user = $this->crearUsuario();

        $token = Password::broker()->createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => self::CLAVE_NUEVA,
            'password_confirmation' => 'OtraClave2026*',
        ])->assertSessionHasErrors('password');
    }

    public function test_invitado_no_puede_cambiar_password(): void
    {
        $this->get('/cambiar-password')
            ->assertRedirect('/login');

        $this->put('/user/password', [
            'current_password' => self::CLAVE_ACTUAL,
            'password' => self::CLAVE_NUEVA,
            'password_confirmation' => self::CLAVE_NUEVA,
        ])->assertRedirect('/login');
    }

    public function test_usuario_sin_2fa_no_puede_cambiar_password(): void
    {
        $user = $this->crearUsuario();

        $this->actingAs($user)
            ->get('/cambiar-password')
            ->assertRedirect(route('two-factor.setup'));

        $this->actingAs($user)
            ->put('/user/password', [
                'current_password' => self::CLAVE_ACTUAL,
                'password' => self::CLAVE_NUEVA,
                'password_confirmation' => self::CLAVE_NUEVA,
            ])->assertRedirect(route('two-factor.setup'));

        $this->assertTrue(Hash::check(
            self::CLAVE_ACTUAL,
            $user->fresh()->password
        ));
    }

    public function test_usuario_autenticado_puede_cambiar_password(): void
    {
        $user = $this->crearUsuario(true);

        $this->actingAs($user)
            ->get('/cambiar-password')
            ->assertOk();

        $this->actingAs($user)
            ->put('/user/password', [
                'current_password' => self::CLAVE_ACTUAL,
                'password' => self::CLAVE_NUEVA,
                'password_confirmation' => self::CLAVE_NUEVA,
            ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check(
            self::CLAVE_NUEVA,
            $user->fresh()->password
        ));

        $this->assertFalse(Hash::check(
            self::CLAVE_ACTUAL,
            $user->fresh()->password
        ));
    }

    public function test_rechaza_password_actual_incorrecta(): void
    {
        $user = $this->crearUsuario(true);

        $this->actingAs($user)
            ->put('/user/password', [
                'current_password' => 'Incorrecta2026*',
                'password' => self::CLAVE_NUEVA,
                'password_confirmation' => self::CLAVE_NUEVA,
            ])->assertSessionHasErrorsIn(
                'updatePassword',
                ['current_password']
            );

        $this->assertTrue(Hash::check(
            self::CLAVE_ACTUAL,
            $user->fresh()->password
        ));
    }

    #[DataProvider('passwordsDebiles')]
    public function test_cambio_rechaza_password_debil(
        string $password
    ): void {
        $user = $this->crearUsuario(true);

        $this->actingAs($user)
            ->put('/user/password', [
                'current_password' => self::CLAVE_ACTUAL,
                'password' => $password,
                'password_confirmation' => $password,
            ])->assertSessionHasErrorsIn(
                'updatePassword',
                ['password']
            );

        $this->assertTrue(Hash::check(
            self::CLAVE_ACTUAL,
            $user->fresh()->password
        ));
    }

    public function test_cambio_password_conserva_google_authenticator(): void
    {
        $user = $this->crearUsuario(true);

        $secret = $user->two_factor_secret;
        $confirmedAt = $user->two_factor_confirmed_at;

        $this->actingAs($user)
            ->put('/user/password', [
                'current_password' => self::CLAVE_ACTUAL,
                'password' => self::CLAVE_NUEVA,
                'password_confirmation' => self::CLAVE_NUEVA,
            ])->assertSessionHasNoErrors();

        $this->assertEquals(
            $secret,
            $user->fresh()->two_factor_secret
        );

        $this->assertEquals(
            $confirmedAt,
            $user->fresh()->two_factor_confirmed_at
        );
    }
    public function test_recuperacion_no_revela_si_el_correo_existe(): void
{
    \Illuminate\Support\Facades\Notification::fake();

    $user = \App\Models\User::factory()->create([
        'rol' => 'administrador',
        'activo' => true,
    ]);

    $mensaje = 'Si el correo está registrado, recibirás un enlace para restablecer tu contraseña.';

    $this->post(route('password.email'), [
        'email' => $user->email,
    ])->assertSessionHas('status', $mensaje);

    $this->post(route('password.email'), [
        'email' => 'inexistente@escuela.test',
    ])->assertSessionHas('status', $mensaje);
}public function test_limita_solicitudes_de_recuperacion(): void
{
    \Illuminate\Support\Facades\Notification::fake();

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('password.email'), [
            'email' => 'inexistente@escuela.test',
        ])->assertStatus(302);
    }

    $this->post(route('password.email'), [
        'email' => 'inexistente@escuela.test',
    ])->assertStatus(429);
}
public function test_limita_intentos_de_restablecimiento(): void
{
    $user = \App\Models\User::factory()->create([
        'rol' => 'administrador',
        'activo' => true,
    ]);

    $datos = [
        'email' => $user->email,
        'token' => 'token-invalido',
        'password' => 'ClavePrueba2026!',
        'password_confirmation' => 'ClavePrueba2026!',
    ];

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('password.update'), $datos)
            ->assertStatus(302);
    }

    $this->post(route('password.update'), $datos)
        ->assertStatus(429);
}
}
