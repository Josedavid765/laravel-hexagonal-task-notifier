<?php

namespace App\Providers;

use App\TaskNotifier\Application\Ports\TaskRepositoryPort;
use App\TaskNotifier\Infrastructure\Repositories\TaskPostgresRepository;
use App\TaskNotifier\Application\Ports\TaskNotifierPort;
use App\TaskNotifier\Infrastructure\Notifiers\N8nTaskNotifier;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\TaskNotifier\Application\Ports\TaskRepositoryPort::class,
            \App\TaskNotifier\Infrastructure\Repositories\TaskPostgresRepository::class,
        );

        $this->app->bind(
            \App\TaskNotifier\Application\Ports\TaskNotifierPort::class,
            \App\TaskNotifier\Infrastructure\Notifiers\N8nTaskNotifier::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
