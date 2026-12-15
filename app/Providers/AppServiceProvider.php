<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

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
        // Direcciones de los recursos en español: /equipos/crear y /equipos/1/editar
        Route::resourceVerbs([
            'create' => 'crear',
            'edit'   => 'editar',
        ]);

        // Regla que autoriza las acciones de administración
        Gate::define('administrar', function (User $user): bool {
            return $user->esAdministrador();
        });
    }
}