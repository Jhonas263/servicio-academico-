<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Responses\PasswordResetLinkResponse;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
{
    $this->app->singleton(
        FailedPasswordResetLinkRequestResponse::class,
        PasswordResetLinkResponse::class
    );

    $this->app->singleton(
        SuccessfulPasswordResetLinkRequestResponse::class,
        PasswordResetLinkResponse::class
    );
}

    public function boot(): void
    {
        // Vistas de autenticación
        Fortify::loginView(function () {
            return view('login');
        });

        Fortify::twoFactorChallengeView(function () {
            return view('auth.two-factor-challenge');
        });
        // Limitar solicitudes de recuperación de contraseña.
RateLimiter::for('password-recovery', function (Request $request) {
    return Limit::perMinute(5)->by($request->ip());
});
$this->app->booted(function () {
    Route::getRoutes()->refreshNameLookups();

    Route::getRoutes()
        ->getByName('password.email')
        ?->middleware('throttle:password-recovery');

    Route::getRoutes()
        ->getByName('password.update')
        ?->middleware('throttle:password-reset');
});

// Limitar intentos de restablecimiento de contraseña.
RateLimiter::for('password-reset', function (Request $request) {
    return Limit::perMinute(5)->by($request->ip());
});
        Fortify::confirmPasswordView(function () {
            return view('auth.confirm-password');
        });

        // Autenticación contra la base de datos
        Fortify::authenticateUsing(function (Request $request) {

            $user = User::where(
                'email',
                $request->email
            )->first();

            if (
                $user &&
                Hash::check($request->password, $user->password) &&
                $user->tieneRol(
                    'administrador',
                    'secretaria',
                    'cajero',
                    'docente',
                    'tutor',
                    'alumno',
                    'direccion',
                    'rh'
                )
            ) {
                return $user;
            }

            return null;
        });
        Fortify::resetUserPasswordsUsing(
        ResetUserPassword::class
        );

        Fortify::updateUserPasswordsUsing(
        UpdateUserPassword::class
        );
        Fortify::redirectUserForTwoFactorAuthenticationUsing(
            RedirectIfTwoFactorAuthenticatable::class
        );

        // Limitar intentos de inicio de sesión
        RateLimiter::for('login', function (Request $request) {

            $throttleKey = Str::transliterate(
                Str::lower(
                    (string) $request->input(Fortify::username())
                ).'|'.$request->ip()
            );

            return Limit::perMinute(5)->by($throttleKey);
        });

        // Limitar intentos de verificación 2FA
        RateLimiter::for('two-factor', function (Request $request) {

            return Limit::perMinute(5)->by(
                $request->session()->get('login.id')
                ?? $request->ip()
            );
        });
        Fortify::requestPasswordResetLinkView(function () {
    return view('auth.forgot-password');
});

Fortify::resetPasswordView(function (Request $request) {
    return view('auth.reset-password', [
        'request' => $request,
    ]);
});
    }
}
