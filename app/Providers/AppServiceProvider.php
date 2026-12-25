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
        // Safety net: a wrong .env (APP_DEBUG=true) on a public domain must never show code, paths or SQL to visitors
        if (!$this->app->runningInConsole()) {
            $host = strtolower((string) request()->getHost());
            $local = in_array($host, ['localhost', '127.0.0.1', '::1', '[::1]'], true) || str_ends_with($host, '.test') || str_ends_with($host, '.local');
            if (!$local) config(['app.debug' => false]);
        }

        // icons.js holds only the icons in use, so rebuild it (once, after the response) when the admin changes one
        $queued = false;
        $rebuild = function () use (&$queued) {
            if ($queued || $this->app->runningUnitTests()) return; // tests use a small fake database: never rewrite the real file
            $queued = true;
            $this->app->terminating(fn () => BuildIcons::build());
        };
        foreach ([Tool::class, MenuItem::class, ServiceCategory::class, Setting::class] as $model) {
            $model::saved($rebuild);
            $model::deleted($rebuild);
        }
    }
}
