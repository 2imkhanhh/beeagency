<?php

namespace App\Providers;

use App\Models\Service;
use App\Services\SiteContentService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.app', 'partials.*'], function ($view): void {
            $siteContent = app(SiteContentService::class);
            $settings = $siteContent->settings();

            $view->with('siteSettings', $settings);
            $view->with('consultServices', $siteContent->consultModalServices());
            $view->with('footerServices', Schema::hasTable('services')
                ? Service::activeOrdered()->get(['id', 'title', 'slug'])
                : collect());
        });
    }
}
