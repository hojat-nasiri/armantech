<?php

namespace App\Providers;

use App\Support\SiteContent;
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
        // Shared layout data (navigation, mega menus, footer) for every page using the main layout.
        View::composer('layouts.app', function ($view) {
            $view->with('site', SiteContent::layout());
        });
    }
}
