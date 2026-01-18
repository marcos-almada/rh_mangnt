<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;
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
        //

        //----------------------------------
        // GATES
        //----------------------------------

        //Definir uma gate para verificar se o usuário é administrador
        Gate::define('admin', function ($user) {
            return $user->role === 'admin'
                ? Response::allow()
                : Response::deny('Você não tem permissão para acessar esta página.');
        });

        //Definir uma gate para verificar se o usuário é rh
        Gate::define('rh', function ($user) {
            return $user->role === 'rh'
                ? Response::allow()
                : Response::deny('Você não tem permissão para acessar esta página.');
        });

        Gate::define('colaborador', function ($user) {
            return $user->role === 'colaborador'
                ? Response::allow()
                : Response::deny('Você não tem permissão para acessar esta página.');
        });
    }
}
