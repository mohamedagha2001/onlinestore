<?php

namespace App\Providers;

 use App\Models\SiteSetting;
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
        // مشاركة إعدادات الموقع مع جميع الصفحات
        $siteSettings = SiteSetting::first();
        View::share('siteSettings', $siteSettings);
    }
}
