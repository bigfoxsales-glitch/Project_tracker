<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(\App\Domain\Projects\Models\Project::class, \App\Domain\Projects\Policies\ProjectPolicy::class);
        Gate::policy(\App\Domain\DailyUpdates\Models\DailyUpdate::class, \App\Domain\DailyUpdates\Policies\DailyUpdatePolicy::class);
        Gate::policy(\App\Domain\Expenses\Models\Expense::class, \App\Domain\Expenses\Policies\ExpensePolicy::class);
        Gate::policy(\App\Domain\Settings\Models\Setting::class, \App\Domain\Settings\Policies\SettingPolicy::class);

        \App\Domain\Projects\Models\Project::observe(\App\Observers\ProjectObserver::class);
        \App\Domain\DailyUpdates\Models\DailyUpdate::observe(\App\Observers\DailyUpdateObserver::class);
        \App\Domain\Expenses\Models\Expense::observe(\App\Observers\ExpenseObserver::class);

        RateLimiter::for('login', function (Request $request) {
            $email = Str::lower((string) $request->input('email'));

            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });
    }
}
