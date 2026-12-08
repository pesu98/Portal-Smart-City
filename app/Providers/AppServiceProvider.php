<?php

namespace App\Providers;

use App\Services\PortalPageHeader;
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
        View::composer('layouts.portal', function ($view): void {
            $view->with('managedPageHeaderImageUrl', app(PortalPageHeader::class)->imageFor(request()));
        });
    }
}
