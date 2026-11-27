<?php

namespace App\Providers;

use Illuminate\Database\Events\ConnectionEstablished;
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
		if (app()->environment('production')) {
			URL::forceScheme('https');
		}
    }
}
