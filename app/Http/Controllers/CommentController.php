<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentStoreRequest;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    // UC4, korak 2: komentari koji cekaju odobrenje, najnoviji prvi
    public function index(Request $request): View
    {
        return view('comment.index', [
            'comments' => Comment::with(['user', 'article'])->where('is_approved', false)->latest()->get(),
        ]);
    }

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

    // UC4, korak 4
    public function approve(Request $request, Comment $comment): RedirectResponse
    {
        $comment->update(['is_approved' => true]);

        return redirect()->route('comments.index')->with('poruka', 'Komentar je odobren');
    }

    // UC4, alternativni tok: neprikladan komentar se brise
    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $comment->delete();

        return redirect()->route('comments.index')->with('poruka', 'Komentar je obrisan');
    }
}
