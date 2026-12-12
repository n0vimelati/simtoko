<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (str_contains((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Alias supaya di view Blade cukup menulis Fmt::rupiah(...)
        if (!class_exists('Fmt', false)) {
            class_alias(\App\Support\Fmt::class, 'Fmt');
        }
    }
}
