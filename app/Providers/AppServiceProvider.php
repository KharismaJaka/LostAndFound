<?php

namespace App\Providers;

use App\Models\Claim;
use App\Models\ClaimEvidence;
use App\Models\Handover;
use App\Models\Item;
use App\Models\User;
use App\Policies\ClaimPolicy;
use App\Policies\HandoverPolicy;
use App\Policies\ItemPolicy;
use App\Policies\UserPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::policy(Item::class, ItemPolicy::class);
        Gate::policy(Claim::class, ClaimPolicy::class);
        Gate::policy(Handover::class, HandoverPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        Gate::define('download-claim-evidence', function (User $user, ClaimEvidence $evidence): bool {
            return app(ClaimPolicy::class)->downloadEvidence($user, $evidence);
        });

        RateLimiter::for('login', function (Request $request): Limit {
            return Limit::perMinute(10)->by(
                Str::lower($request->string('email')->toString()).'|'.$request->ip()
            );
        });

        RateLimiter::for('api', function (Request $request): Limit {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('claims', function (Request $request): Limit {
            return Limit::perMinute(15)->by($request->user()?->id ?: $request->ip());
        });
    }
}
