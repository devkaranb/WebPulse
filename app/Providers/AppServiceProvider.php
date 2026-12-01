<?php

namespace App\Providers;

use App\Models\Scan;
use App\Models\Website;
use App\Policies\ScanPolicy;
use App\Policies\UserPolicy;
use App\Policies\WebsitePolicy;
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
        Gate::policy(Website::class, WebsitePolicy::class);
        Gate::policy(Scan::class, ScanPolicy::class);
        Gate::policy(\App\Models\User::class, UserPolicy::class);
    }
}
