<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    // Naslovna: objavljeni clanci, najnoviji prvi, 10 po strani; ?kategorija= i ?tag= filtriraju listu
    public function index(Request $request): View
    {
        $articles = Article::with('category')
            ->where('status', 'published')
            ->when($request->query('kategorija'), fn ($query, $id) => $query->where('category_id', $id))
            ->when($request->query('tag'), fn ($query, $id) => $query->whereHas('tags', fn ($tags) => $tags->where('tags.id', $id)))
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('portal.index', [
            'articles' => $articles,
            'categories' => Category::orderBy('name')->get(),
            'category' => Category::find($request->query('kategorija')),
            'tag' => Tag::find($request->query('tag')),
        ]);
    }

    // Stranica clanka: samo objavljen clanak, sa odobrenim komentarima
    public function show(Request $request, Article $article): View
    {
        abort_unless($article->status === 'published', 404);

        // Gost se posle prijave vraca na ovaj clanak (UC3, alternativni tok)
        if (! $request->user()) {
            redirect()->setIntendedUrl(route('portal.show', $article));
        }

        $article->increment('views');

        return view('portal.show', [
            'article' => $article->load(['category', 'author', 'tags']),
            'comments' => $article->comments()->with('user')->where('is_approved', true)->latest()->get(),
        ]);
    }
}
