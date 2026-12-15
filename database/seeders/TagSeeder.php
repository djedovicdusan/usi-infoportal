<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Svi tagovi koji se pojavljuju u clancima iz n1_clanci.json.
     */
    public function run(): void
    {
        $articles = json_decode(file_get_contents(database_path('data/n1_clanci.json')), true);

        foreach ($articles as $article) {
            foreach ($article['tags'] as $name) {
                // firstOrCreate: isti tag se pojavljuje u vise clanaka, a u tabeli treba samo jednom
                Tag::firstOrCreate(['name' => $name]);
            }
        }
    }
}
