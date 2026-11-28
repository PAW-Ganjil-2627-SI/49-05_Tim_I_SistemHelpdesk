<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Teknisi;
use App\Policies\TeknisiPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('manage-teknisi', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::policy(Teknisi::class, TeknisiPolicy::class);
    }
}
