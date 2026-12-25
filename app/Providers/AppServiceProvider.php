<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        // Hanya admin yang boleh menambah, mengubah, dan menghapus province
        Gate::define('manage-provinces', fn (User $user) => $user->isAdmin());

        // Gate baru Tugas 3
    Gate::define('manage-regions', fn (User $user) => $user->isAdmin() || $user->isOperator());
    Gate::define('restore-regions', fn (User $user) => $user->isAdmin());
    }
}
