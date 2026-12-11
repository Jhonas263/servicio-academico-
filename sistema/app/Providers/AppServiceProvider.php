<?php

namespace App\Providers;

use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\MessageConverter;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Mail::extend('brevo', function () {
            return new class extends AbstractTransport {
                protected function doSend(SentMessage $message): void
                {
                    $email = MessageConverter::toEmail($message->getOriginalMessage());
                    $to = array_map(fn ($addr) => [
                        'email' => $addr->getAddress(),
                        'name' => $addr->getName() ?: $addr->getAddress(),
                    ], $email->getTo());

                    $endpoint = 'https://' . 'api.' . 'brevo.' . 'com/v3/smtp/email';

                    Http::withHeaders([
                        'api-key' => env('BREVO_API_KEY'),
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ])->post($endpoint, [
                        'sender' => [
                            'name' => 'Servicio Academico UTT',
                            'email' => env('BREVO_SENDER_EMAIL'),
                        ],
                        'to' => $to,
                        'subject' => $email->getSubject(),
                        'htmlContent' => $email->getHtmlBody() ?: nl2br((string) $email->getTextBody()),
                    ])->throw();
                }

                public function __toString(): string
                {
                    return 'brevo';
                }
            };
        });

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
