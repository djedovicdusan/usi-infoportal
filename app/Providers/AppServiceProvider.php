<?php

namespace App\Providers;

use App\Models\Article;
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

        // Pravila za jedan clanak, po dijagramu stanja

        // Clanak u redakciji vidi njegov autor i urednik
        Gate::define('view-article', fn (User $user, Article $article) => $user->id === $article->author_id || $user->role === 'editor');

        // Autor menja svoj nacrt, a urednik clanak na pregledu
        Gate::define('update-article', fn (User $user, Article $article) => ($user->id === $article->author_id && $article->status === 'draft')
            || ($user->role === 'editor' && $article->status === 'in_review'));

        // Na pregled salje samo autor, i to nacrt koji je kompletan
        Gate::define('submit-article', fn (User $user, Article $article) => $user->id === $article->author_id && $article->canBeSubmitted());

        // Autor brise svoj nacrt, a urednik arhiviran clanak
        Gate::define('delete-article', fn (User $user, Article $article) => ($user->id === $article->author_id && $article->status === 'draft')
            || ($user->role === 'editor' && $article->status === 'archived'));
    }
}
