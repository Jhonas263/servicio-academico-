<?php

namespace App\Providers;

use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(Login::class, function (Login $event) {
            try {
                DB::table('audit_logs')->insert([
                    'user_id' => $event->user->id ?? null,
                    'email' => $event->user->email ?? null,
                    'evento' => 'Login Exitoso',
                    'ip_address' => request()->ip(),
                    'user_agent' => substr((string) request()->userAgent(), 0, 250),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } catch (\Throwable $e) {}
        });

        Event::listen(Failed::class, function (Failed $event) {
            try {
                DB::table('audit_logs')->insert([
                    'user_id' => $event->user->id ?? null,
                    'email' => $event->credentials['email'] ?? 'desconocido',
                    'evento' => 'Intento Fallido',
                    'ip_address' => request()->ip(),
                    'user_agent' => substr((string) request()->userAgent(), 0, 250),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } catch (\Throwable $e) {}
        });

        Event::listen(Logout::class, function (Logout $event) {
            try {
                DB::table('audit_logs')->insert([
                    'user_id' => $event->user->id ?? null,
                    'email' => $event->user->email ?? null,
                    'evento' => 'Cierre de Sesión',
                    'ip_address' => request()->ip(),
                    'user_agent' => substr((string) request()->userAgent(), 0, 250),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } catch (\Throwable $e) {}
        });
    }
}
