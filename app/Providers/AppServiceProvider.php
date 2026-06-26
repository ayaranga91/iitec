<?php

namespace App\Providers;

use App\Services\GeneralSettingsService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        Gate::before(function ($user, string $ability) {
            return $user->hasRole('super_admin') ? true : null;
        });

        View::composer('*', function ($view) {
            $companySettings = app(GeneralSettingsService::class)->publicData();

            $view->with('companySettings', $companySettings);
        });
    }
}
