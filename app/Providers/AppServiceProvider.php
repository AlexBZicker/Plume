<?php

namespace App\Providers;

use App\Models\User;
use App\Support\Securite;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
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
        Gate::define('admin', fn (User $user) => (bool) $user->admin);
        // Toute connexion (formulaire, inscription, « rester connecté ») est notée et signalée.
        Event::listen(Login::class, fn (Login $e) => Securite::enregistrerConnexion($e->user));
    }
}
