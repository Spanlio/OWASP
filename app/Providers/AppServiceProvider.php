<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Fail loudly during development on lazy loading or silently dropped attributes.
        Model::shouldBeStrict(! $this->app->isProduction());

        Gate::define('admin', fn (User $user) => $user->is_admin);

        // Password policy used by registration and password change.
        // uncompromised() checks known data breaches (only a 5-character hash prefix is sent).
        Password::defaults(fn () => Password::min(12)->max(128)->mixedCase()->numbers()->uncompromised());

        // Per-IP limits. Login also has a per-account limit in LoginController.
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(20)->by($request->ip()));
        RateLimiter::for('tickets', fn (Request $request) => Limit::perMinute(5)->by($request->user()->id));
        RateLimiter::for('register', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
    }
}
