<?php
// V3.0.1 — AppServiceProvider. View composer onboarding dihapus bersama fitur tutorial.
namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        if ($this->app->environment('production') || isset($_SERVER['VERCEL'])) {
            URL::forceScheme('https');
        }
    }
}
