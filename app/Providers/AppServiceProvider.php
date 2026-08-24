<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\WebSetting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $setting = null;

        if (Schema::hasTable('web_settings')) {
            $setting = WebSetting::first();
        }

        View::share('setting', $setting);
    }
}