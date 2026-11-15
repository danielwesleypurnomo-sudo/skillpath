<?php
// V3.0.0 — share onboarding state ke semua halaman (tutorial berlanjut lintas halaman, gaya game)
namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        View::composer('layouts.skillpath', function ($view) {
            $user = auth()->user();
            $state = (object) ['status' => 'not_started', 'current_step' => 0];
            if ($user) {
                try {
                    $found = DB::table('user_onboarding')->where('user_id', $user->user_id)->first();
                    if ($found) $state = $found;
                } catch (\Throwable $e) { /* tabel hilang: default */ }
            }
            $auto = in_array($state->status, ['not_started', 'in_progress'], true)
                || request()->get('tutorial') === '1';
            $view->with('onboardingState', $state)->with('onboardingAuto', $auto);
        });
    }
}
