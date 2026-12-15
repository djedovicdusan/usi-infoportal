<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Rubrike portala (iste kao kategorije clanaka u n1_clanci.json).
     */
    public function run(): void
    {
        $categories = [
            'Vesti' => 'Najvažnije vesti iz Srbije: politika, društvo i hronika.',
            'Svet' => 'Događaji iz sveta i međunarodna politika.',
            'Region' => 'Vesti iz zemalja regiona.',
            'Biznis' => 'Ekonomija, privreda, finansije i tržište rada.',
            'Kultura' => 'Film, muzika, knjige, pozorište i izložbe.',
            'Magazin' => 'Zabava, poznate ličnosti, zdravlje i životni stil.',
            'Kolumne' => 'Autorski tekstovi i komentari kolumnista.',
        ];

        foreach ($categories as $name => $description) {
            Category::firstOrCreate(['name' => $name], ['description' => $description]);
        }
    }
}
