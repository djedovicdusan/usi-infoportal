<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleStoreRequest;
use App\Http\Requests\ArticleUpdateRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ArticleController extends Controller
{
    // UC1, korak 2: novinar vidi svoje clanke, a urednik sve
    public function index(Request $request): View
    {
        $query = $request->user()->can('publish-articles') ? Article::query() : $request->user()->articles();

        return view('article.index', [
            // Clanci iz seedera imaju isto vreme upisa, pa id odredjuje redosled medju njima
            'articles' => $query->with(['category', 'author'])->latest()->latest('id')->paginate(20),
        ]);
    }

    public function create(Request $request): View
    {
        return view('article.create', [
            'article' => new Article,
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    // UC1, korak 6: novi clanak je nacrt, a autor je prijavljen korisnik
    public function store(ArticleStoreRequest $request): RedirectResponse
    {
        $article = $request->user()->articles()->create($request->safe()->except('tags'));
        $article->tags()->sync($request->validated('tags', []));

        return redirect()->route('articles.show', $article)->with('poruka', 'Članak je sačuvan kao nacrt');
    }

    public function show(Request $request, Article $article): View
    {
        Gate::authorize('view-article', $article);

        return view('article.show', [
            'article' => $article->load(['category', 'author', 'editor', 'tags']),
        ]);
    }

    public function edit(Request $request, Article $article): View
    {
        Gate::authorize('update-article', $article);

        return view('article.edit', [
            'article' => $article,
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    // Novinar menja svoj nacrt, a urednik clanak na pregledu (dijagram stanja)
    public function update(ArticleUpdateRequest $request, Article $article): RedirectResponse
    {
        Gate::authorize('update-article', $article);

        $article->update($request->safe()->except('tags'));
        $promene = $article->tags()->sync($request->validated('tags', []));

        // Tagovi su u drugoj tabeli, pa update() ne vidi njihovu promenu: updated_at osvezavamo rucno
        if ($promene['attached'] || $promene['detached']) {
            $article->touch();
        }

        return redirect()->route('articles.show', $article)->with('poruka', 'Članak je sačuvan');
    }

    // Brisu se samo nacrt (autor) i arhiviran clanak (urednik)
    public function destroy(Request $request, Article $article): RedirectResponse
    {
        Gate::authorize('delete-article', $article);

        $article->delete();

        return redirect()->route('articles.index')->with('poruka', 'Članak je obrisan');
    }

    // UC1, korak 8: nacrt -> na pregledu
    public function submit(Request $request, Article $article): RedirectResponse
    {
        Gate::authorize('submit-article', $article);

        $article->update(['status' => 'in_review']);

        return redirect()->route('articles.show', $article)->with('poruka', 'Članak je poslat na pregled');
    }

    // UC2, korak 2: lista „Na pregledu” (dijagram sekvenci, poruke 2-4)
    public function review(Request $request): View
    {
        return view('article.review', [
            'articles' => Article::with(['author', 'category'])->where('status', 'in_review')->latest('updated_at')->get(),
        ]);
    }

    // UC2, korak 6: objava (dijagram sekvenci, poruke 10-14)
    public function publish(Request $request, Article $article): RedirectResponse
    {
        if ($article->status !== 'in_review') {
            return redirect()->route('articles.review')->with('greska', 'Članak više nije na pregledu');
        }

        $article->publish($request->user());

        return redirect()->route('articles.show', $article)->with('poruka', 'Članak je objavljen');
    }

    // UC2, alternativni tok: vracanje na doradu (na pregledu -> nacrt)
    public function returnToDraft(Request $request, Article $article): RedirectResponse
    {
        if ($article->status !== 'in_review') {
            return redirect()->route('articles.review')->with('greska', 'Članak više nije na pregledu');
        }

        $article->update(['status' => 'draft']);

        return redirect()->route('articles.review')->with('poruka', 'Članak je vraćen na doradu');
    }

    // Objavljen -> arhiviran (dijagram stanja)
    public function archive(Request $request, Article $article): RedirectResponse
    {
        if ($article->status !== 'published') {
            return redirect()->route('articles.show', $article)->with('greska', 'Arhivira se samo objavljen članak');
        }

        $article->update(['status' => 'archived']);

        return redirect()->route('articles.show', $article)->with('poruka', 'Članak je arhiviran');
    }
}
