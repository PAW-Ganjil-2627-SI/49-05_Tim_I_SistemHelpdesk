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
        // Gate Modul C: FAQ
        Gate::define('kelola-faq-baru', fn(User $user) => $user->hasRole('admin'));

        // Gate Modul B: Teknisi
        Gate::define('manage-teknisi', fn(User $user) => $user->hasRole('admin'));

        // Policy Modul B: Teknisi
        Gate::policy(Teknisi::class, TeknisiPolicy::class);
    }
}