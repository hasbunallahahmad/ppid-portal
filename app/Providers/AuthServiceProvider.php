<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\ActivityLog;
use App\Policies\ActivityLogPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        ActivityLog::class => ActivityLogPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
