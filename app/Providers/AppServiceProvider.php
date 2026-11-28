<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Database\Events\ConnectionEstablished;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Configura el formato de fechas para compatibilidad nativa con Microsoft SQL Server
        Event::listen(ConnectionEstablished::class, function (ConnectionEstablished $event) {
            if ($event->connectionName === 'sqlsrv' || $event->connection->getDriverName() === 'sqlsrv') {
                $event->connection->getPdo()->exec('SET DATEFORMAT ymd;');
            }
        });

        // Personalización del correo institucional de verificación de cuenta
        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            $nombreCompleto = trim(($notifiable->name ?? '') . ' ' . ($notifiable->last_name ?? ''));
            if (empty($nombreCompleto)) {
                $nombreCompleto = 'Usuario Institucional';
            }

            return (new MailMessage)
                ->subject('Verificación de Correo Electrónico - ' . config('app.name'))
                ->view('emails.verify-email', [
                    'user' => $notifiable,
                    'nombreCompleto' => $nombreCompleto,
                    'email' => $notifiable->getEmailForVerification(),
                    'url' => $url,
                ])
                ->text('emails.verify-email-text', [
                    'user' => $notifiable,
                    'nombreCompleto' => $nombreCompleto,
                    'email' => $notifiable->getEmailForVerification(),
                    'url' => $url,
                ]);
        });
		if (app()->environment('production')) {
			URL::forceScheme('https');
		}
    }
}