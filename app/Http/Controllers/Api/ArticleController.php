<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ArticleStoreRequest;
use App\Http\Requests\Api\ArticleUpdateRequest;
use App\Http\Resources\Api\ArticleCollection;
use App\Http\Resources\Api\ArticleResource;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ArticleController extends Controller
{
    // GET /api/articles: objavljeni clanci, najnoviji prvi, 20 po strani (?page=2)
    public function index(Request $request): ArticleCollection
    {
        $articles = Article::where('status', 'published')
            ->latest('published_at')
            ->latest('id')
            ->paginate(20);

        return new ArticleCollection($articles);
    }

    // POST /api/articles: novi clanak je uvek nacrt (201); refresh() ucita status i views koje upisuje baza
    public function store(ArticleStoreRequest $request): ArticleResource
    {
        $article = Article::create($request->validated())->refresh();

        return new ArticleResource($article);
    }

    // GET /api/articles/{article}: jedan clanak; ako ne postoji, 404 (routes/api.php)
    public function show(Request $request, Article $article): ArticleResource
    {
        return new ArticleResource($article);
    }

    // PUT ili PATCH: menja se samo nacrt ili clanak na pregledu (dijagram stanja), inace 409
    public function update(ArticleUpdateRequest $request, Article $article): ArticleResource|JsonResponse
    {
        if (! in_array($article->status, ['draft', 'in_review'])) {
            return response()->json(['message' => 'Menja se samo nacrt ili članak na pregledu'], 409);
        }

        $article->update($request->validated());

        return new ArticleResource($article);
    }

    // DELETE: brise se samo nacrt ili arhiviran clanak, inace 409; uspeh je 204 bez sadrzaja
    public function destroy(Request $request, Article $article): Response|JsonResponse
    {
        if (! in_array($article->status, ['draft', 'archived'])) {
            return response()->json(['message' => 'Briše se samo nacrt ili arhiviran članak'], 409);
        }

        $article->delete();

        return response()->noContent();
    }
}
