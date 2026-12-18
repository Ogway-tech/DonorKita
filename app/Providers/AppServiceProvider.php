<?php

namespace App\Providers;

use App\Models\BloodRequest;
use App\Models\Donor;
use App\Policies\BloodRequestPolicy;
use App\Policies\DonorPolicy;
use Illuminate\Support\Carbon;
use Illuminate\Pagination\Paginator;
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
        Carbon::setLocale(config('app.locale', 'id'));

        Gate::policy(BloodRequest::class, BloodRequestPolicy::class);
        Gate::policy(Donor::class, DonorPolicy::class);

        Paginator::useTailwind();
    }
}
