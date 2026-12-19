<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentStoreRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    // UC3, korak 4: komentar se cuva kao neodobren
    public function store(CommentStoreRequest $request, Article $article): RedirectResponse
    {
        abort_unless($article->status === 'published', 404);

        $article->comments()->create([
            'body' => $request->validated('body'),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('portal.show', $article)->with('poruka', 'Komentar će biti prikazan kada ga urednik odobri');
    }
}
