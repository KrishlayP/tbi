<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        require_once app_path('Helpers/helpers.php');
        if (config('app.env') === 'production') {
                URL::forceScheme('https');
            }

        // Share $authUser once per request to all views — avoids Auth::user() being called
        // 9+ times in master.blade.php and sidebar.blade.php on every page load
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $view->with('authUser', Auth::user());
            }
        });
    }
}
