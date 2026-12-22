<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('reviews', fn (Request $request) => Limit::perMinutes(10, 5)
            ->by('reviews:'.$request->ip())
            ->response(fn (Request $request) => redirect()->route('desa-salam.ulasan')->withFragment('tulis-ulasan')
                ->withErrors(['rating' => 'Terlalu banyak kiriman. Coba lagi dalam 10 menit.'])
                ->withInput($request->only('name', 'rating', 'comment'))));
        Gate::define('manage-content', fn (User $u, string $section) => $u->canManageSection($section));
        Gate::define('moderate-reviews', fn (User $u) => $u->isActiveAdmin());
        Gate::define('manage-users', fn (User $u) => $u->isActiveAdmin());
    }
}
