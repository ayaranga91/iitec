<?php

namespace App\Providers;

use App\Models\HomeSection;
use App\Policies\HomeSectionPolicy;
use App\Services\AdminViewDataService;
use App\Services\StorefrontViewDataService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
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
        Gate::policy(HomeSection::class, HomeSectionPolicy::class);

        Gate::before(function ($user, string $ability) {
            return $user->hasRole('super_admin') ? true : null;
        });

        View::composer('layouts.store', function ($view) {
            $shared = app(StorefrontViewDataService::class)->shared();

            View::share($shared);
            $view->with($shared);
        });

        View::composer('layouts.admin', function ($view) {
            $shared = app(AdminViewDataService::class)->shared();

            View::share($shared);
            $view->with($shared);
        });
    }
}
