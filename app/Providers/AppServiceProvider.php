<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// 1. Importamos los Puertos (Interfaces)
use App\TaskNotifier\Application\Ports\TaskRepositoryPort;
use App\TaskNotifier\Application\Ports\TaskNotifierPort;

// 2. Importamos los Adaptadores (Clases reales)
use App\TaskNotifier\Infrastructure\Repositories\TaskPostgresRepository;
use App\TaskNotifier\Infrastructure\Notifiers\N8nNullNotifier;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Vinculamos el Repositorio de Postgres al Puerto de Repositorio
        $this->app->bind(TaskRepositoryPort::class, TaskPostgresRepository::class);

        // Vinculamos el Notificador "Mudo" (Null Object) al Puerto de Notificador
        // Esto evita el Error 500 por timeout con n8n
        $this->app->bind(TaskNotifierPort::class, N8nNullNotifier::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}