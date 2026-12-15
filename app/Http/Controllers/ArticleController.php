<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleStoreRequest;
use App\Http\Requests\ArticleUpdateRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $articles = Article::all();

        return view('article.index', [
            'articles' => $articles,
        ]);
    }

    public function create(Request $request): View
    {
        return view('article.create');
    }

    public function store(ArticleStoreRequest $request): RedirectResponse
    {
        $article = Article::create($request->validated());

        $request->session()->flash('article.id', $article->id);

        return redirect()->route('articles.index');
    }

    public function show(Request $request, Article $article): View
    {
        return view('article.show', [
            'article' => $article,
        ]);
    }

    public function edit(Request $request, Article $article): View
    {
        return view('article.edit', [
            'article' => $article,
        ]);
    }

    public function update(ArticleUpdateRequest $request, Article $article): RedirectResponse
    {
        $article->update($request->validated());

        $request->session()->flash('article.id', $article->id);

        return redirect()->route('articles.index');
    }

    public function destroy(Request $request, Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('articles.index');
    }
}
