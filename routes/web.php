<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TagController;
use App\Models\Article;
use Illuminate\Support\Facades\Route;

// Javni deo: naslovna i stranica clanka (vide ih i gosti)
Route::get('/', [PortalController::class, 'index'])->name('home');
Route::get('/clanci/{article}', [PortalController::class, 'show'])->name('portal.show');

// Posle prijave: urednik ide na listu za pregled, novinar na svoje clanke, citalac na naslovnu
Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'editor' => redirect()->route('articles.review'),
        'journalist' => redirect()->route('articles.index'),
        default => redirect()->route('home'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // UC3: komentar pise svaki prijavljen korisnik
    Route::post('/clanci/{article}/komentari', [CommentController::class, 'store'])->name('comments.store');

    // UC3, alternativni tok: link „Prijava” ispod komentara; gost ide na prijavu, pa nazad na formu za komentar
    Route::get('/clanci/{article}/komentarisi', fn (Article $article) => redirect()->route('portal.show', $article)->withFragment('komentari'))->name('comments.create');
});

// Redakcija: adrese su na srpskom, a imena ruta i parametri na engleskom (articles.index, {article})
Route::middleware('auth')->prefix('redakcija')->group(function () {
    // UC1: novinar (i urednik) pise clanke i salje ih na pregled
    Route::middleware('can:write-articles')->group(function () {
        Route::resource('clanci', ArticleController::class)->parameters(['clanci' => 'article'])->names('articles');
        Route::patch('clanci/{article}/posalji', [ArticleController::class, 'submit'])->name('articles.submit');
    });

    // UC2 (referentni): samo urednik
    Route::middleware('can:publish-articles')->group(function () {
        Route::get('na-pregledu', [ArticleController::class, 'review'])->name('articles.review');
        Route::patch('clanci/{article}/objavi', [ArticleController::class, 'publish'])->name('articles.publish');
        Route::patch('clanci/{article}/vrati', [ArticleController::class, 'returnToDraft'])->name('articles.return');
        Route::patch('clanci/{article}/arhiviraj', [ArticleController::class, 'archive'])->name('articles.archive');

        // Sifarnici: obican CRUD, bez posebne stranice za jedan red (show)
        Route::resource('kategorije', CategoryController::class)->parameters(['kategorije' => 'category'])->names('categories')->except(['show']);
        Route::resource('tagovi', TagController::class)->parameters(['tagovi' => 'tag'])->names('tags')->except(['show']);
    });

    // UC4: moderacija komentara, samo urednik
    Route::middleware('can:moderate-comments')->group(function () {
        Route::resource('komentari', CommentController::class)->parameters(['komentari' => 'comment'])->names('comments')->only(['index', 'destroy']);
        Route::patch('komentari/{comment}/odobri', [CommentController::class, 'approve'])->name('comments.approve');
    });
});

require __DIR__.'/auth.php';
