<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Komentari citalaca na 10 najnovijih objavljenih clanaka; polovina ceka odobrenje urednika.
     */
    public function run(): void
    {
        $texts = [
            'Odličan tekst, hvala na detaljima.',
            'Konačno neko da napiše kako stvari stoje.',
            'Da li postoji nastavak ove priče?',
            'Ne slažem se sa zaključkom, ali dobro je napisano.',
            'Hvala što pratite ovu temu.',
            'Fali mi izjava druge strane.',
            'Ovo treba da pročita što više ljudi.',
            'Zanimljivo, nisam znao za ovo.',
        ];

        $readers = User::where('role', 'reader')->get();
        $articles = Article::where('status', 'published')->orderByDesc('published_at')->take(10)->get();

        foreach ($articles as $i => $article) {
            foreach ($readers as $j => $reader) {
                Comment::create([
                    'body' => $texts[($i + $j) % count($texts)],
                    // Svaki drugi komentar je odobren, ostali cekaju urednika (UC4)
                    'is_approved' => ($i + $j) % 2 === 0,
                    'article_id' => $article->id,
                    'user_id' => $reader->id,
                ]);
            }
        }
    }
}
