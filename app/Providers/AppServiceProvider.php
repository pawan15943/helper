<?php

namespace App\Providers;

use App\Console\Commands\BuildIcons;
use App\Models\MenuItem;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\Tool;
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
        // icons.js holds only the icons in use, so rebuild it (once, after the response) when the admin changes one
        $queued = false;
        $rebuild = function () use (&$queued) {
            if ($queued) return;
            $queued = true;
            $this->app->terminating(fn () => BuildIcons::build());
        };
        foreach ([Tool::class, MenuItem::class, ServiceCategory::class, Setting::class] as $model) {
            $model::saved($rebuild);
            $model::deleted($rebuild);
        }
    }
}
