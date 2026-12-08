<?php

namespace App\Providers;

use App\Enums\Role;
use App\Services\Sms\LogSmsSender;
use App\Services\Sms\SmsSender;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SmsSender::class, fn () => match (config('caregiver.sms_driver')) {
            default => new LogSmsSender,
        });
    }

    public function boot(): void
    {
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());

        // Super admins hold every permission (abilities named like "courses.manage").
        // Policy methods that are hard-coded to false (e.g. deleting audit logs) still apply to them.
        Gate::before(fn ($user, string $ability) => str_contains($ability, '.') && $user->hasRole(Role::SuperAdmin->value) ? true : null);

        RateLimiter::for('otp', fn (Request $request) => [
            Limit::perHour(5)->by('otp:'.preg_replace('/\D/', '', (string) $request->input('phone'))),
            Limit::perHour(20)->by('otp-ip:'.$request->ip()),
        ]);
        RateLimiter::for('otp-verify', fn (Request $request) => Limit::perMinute(10)->by('otpv:'.$request->ip()));
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)->by('login:'.$request->input('email').$request->ip()));
    }
}
