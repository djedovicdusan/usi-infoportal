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
        // Dozvole po ulogama: reader (citalac), journalist (novinar), editor (urednik)
        Gate::define('write-articles', fn (User $user) => in_array($user->role, ['journalist', 'editor']));
        Gate::define('publish-articles', fn (User $user) => $user->role === 'editor');
        Gate::define('moderate-comments', fn (User $user) => $user->role === 'editor');
    }
}
