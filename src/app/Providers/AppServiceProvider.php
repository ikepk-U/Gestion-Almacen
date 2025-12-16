<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\User;
use App\View\Composers\CategoriesComposer;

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
        $user = User::first(); // simulamos primer usuario
        View::share('user', $user); // ahora $user estará disponible en todas las vistas
        View::composer('*', CategoriesComposer::class); // Inyecta $allCategories en TODAS las vistas
    }
}
