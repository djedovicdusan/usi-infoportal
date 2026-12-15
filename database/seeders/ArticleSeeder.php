<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * 80 clanaka sa portala N1 (naslov, uvod, kategorija, tagovi, datum i link do originala).
     */
    public function run(): void
    {
        $articles = json_decode(file_get_contents(database_path('data/n1_clanci.json')), true);

        $journalists = User::where('role', 'journalist')->get();
        $editor = User::where('role', 'editor')->first();

        foreach ($articles as $index => $data) {
            // Objavljen i arhiviran clanak je prosao kroz urednika i imao je citanja
            $wasPublished = in_array($data['status'], ['published', 'archived']);

            $article = Article::create([
                'title' => $data['title'],
                'lead' => $data['lead'],
                // Pun tekst N1 clanka ne cuvamo (autorska prava), samo link do originala
                'body' => 'Ceo tekst pročitajte na portalu N1: '.$data['source_url'],
                'source_url' => $data['source_url'],
                'status' => $data['status'],
                'published_at' => $data['published_at'],
                'views' => $wasPublished ? random_int(50, 5000) : 0,
                'category_id' => Category::where('name', $data['category'])->value('id'),
                // Novinari se smenjuju: parni clanci prvom, neparni drugom
                'author_id' => $journalists[$index % $journalists->count()]->id,
                'editor_id' => $wasPublished ? $editor->id : null,
            ]);

            // Veza vise-prema-vise: upis u tabelu article_tag
            $article->tags()->attach(Tag::whereIn('name', $data['tags'])->pluck('id'));
        }
    }
}
