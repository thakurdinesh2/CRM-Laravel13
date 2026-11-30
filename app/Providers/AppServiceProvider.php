<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('database.default') === 'mysql') {
            try {
                DB::statement("SET time_zone = '+05:30'");
            } catch (\Throwable) {
                // The office database may be starting. Pages report the connection error themselves.
            }
        }

        if (! class_exists('Office', false)) {
            class_alias(\App\Support\Office::class, 'Office');
        }
    }
}
