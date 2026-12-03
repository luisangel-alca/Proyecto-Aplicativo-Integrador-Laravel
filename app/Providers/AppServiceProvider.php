<?php

namespace App\Providers;

use App\Models\Factura;
use App\Models\User;
use App\Policies\FacturaPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Carbon::setLocale(config('app.locale'));

        Gate::policy(Factura::class, FacturaPolicy::class);

        // Gate simple para la exportación de reportes a PDF / Excel.
        Gate::define('exportar-reportes', fn (User $user) => $user->can('reportes.exportar'));
    }
}
