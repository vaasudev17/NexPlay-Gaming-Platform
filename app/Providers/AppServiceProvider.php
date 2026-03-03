<?php

namespace App\Providers;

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
        if ($tab = request()->query('tab')) {
            config(['session.cookie' => config('session.cookie') . '_v2_' . $tab]);
            \Illuminate\Support\Facades\URL::defaults(['tab' => $tab]);
        }
    }
}
