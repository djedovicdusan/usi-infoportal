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
        // integer() uvek vrati broj (0 kad parametra nema), pa ni ?kategorija[]=1 ne obara stranu
        $category = Category::find($request->integer('kategorija'));
        $tag = Tag::find($request->integer('tag'));

        // Link na obrisanu kategoriju ili tag: 404, a ne prazna naslovna
        abort_if($request->filled('kategorija') && ! $category, 404);
        abort_if($request->filled('tag') && ! $tag, 404);

        $articles = Article::with('category')
            ->where('status', 'published')
            ->when($category, fn ($query) => $query->where('category_id', $category->id))
            ->when($tag, fn ($query) => $query->whereHas('tags', fn ($tags) => $tags->where('tags.id', $tag->id)))
            ->latest('published_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('portal.index', [
            'articles' => $articles,
            'categories' => Category::orderBy('name')->get(),
            'category' => $category,
            'tag' => $tag,
        ]);
    }

    // Stranica clanka: samo objavljen clanak, sa odobrenim komentarima
    public function show(Request $request, Article $article): View
    {
        abort_unless($article->status === 'published', 404);

        // Citanje nije izmena: broj pregleda raste, a updated_at („Izmenjen”) ostaje isti
        Article::withoutTimestamps(fn () => $article->increment('views'));

        return view('portal.show', [
            'article' => $article->load(['category', 'author', 'tags']),
            'comments' => $article->comments()->with('user')->where('is_approved', true)->latest()->get(),
        ]);
    }
}
