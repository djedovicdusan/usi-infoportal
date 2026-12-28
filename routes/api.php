<?php

use App\Http\Controllers\Api\ArticleController;
use Illuminate\Support\Facades\Route;

// CRUD za clanke: GET (lista i jedan), POST, PUT/PATCH i DELETE na adresi /api/articles
// Imena ruta dobijaju prefiks "api." da se ne bi poklopila sa web rutama (articles.index...)
Route::apiResource('articles', ArticleController::class)
    ->names('api.articles')
    ->missing(fn () => response()->json(['message' => 'Članak ne postoji'], 404));
