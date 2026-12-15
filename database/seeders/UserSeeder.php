<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Demo nalozi za sve tri uloge (lozinka svima je "password").
     */
    public function run(): void
    {
        $users = [
            ['name' => 'Jelena Marković', 'email' => 'jelena@infoportal.test', 'role' => 'editor'],
            ['name' => 'Marko Ilić', 'email' => 'marko@infoportal.test', 'role' => 'journalist'],
            ['name' => 'Milica Nikolić', 'email' => 'milica@infoportal.test', 'role' => 'journalist'],
            ['name' => 'Ana Petrović', 'email' => 'ana@infoportal.test', 'role' => 'reader'],
            ['name' => 'Stefan Jovanović', 'email' => 'stefan@infoportal.test', 'role' => 'reader'],
        ];

        foreach ($users as $user) {
            // Factory dopunjava lozinku i ostala polja, mi zadajemo ime, email i ulogu
            User::factory()->create($user);
        }
    }
}
