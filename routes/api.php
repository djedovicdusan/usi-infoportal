<?php

use App\Http\Controllers\Api\ArticleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Imena ruta dobijaju prefiks "api." da se ne bi poklopila sa web rutama (articles.index...)
Route::apiResource('articles', ArticleController::class)->names('api.articles');
