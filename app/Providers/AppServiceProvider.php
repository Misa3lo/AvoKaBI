<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Plot;
use App\Models\UserPlot; // Asegúrate de que el nombre del modelo sea correcto
use App\Models\PlotElement;
use App\Observers\KenworthyObserver;
use App\Observers\AuditObserver;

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
        // Cada que pase algo en estos modelos, el AuditObserver lo registrará
        Plot::observe(AuditObserver::class);
        PlotElement::observe(KenworthyObserver::class);
        UserPlot::observe(AuditObserver::class); // Descomenta cuando tengas el modelo Dueño
    }
}
