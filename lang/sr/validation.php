<?php

// Poruke validacije na srpskom (APP_LOCALE=sr); pravila kojih ovde nema ostaju na engleskom
return [
    'required' => ':Attribute je obavezno polje.',
    'min' => [
        'string' => ':Attribute mora imati najmanje :min karaktera.',
    ],
    'max' => [
        'string' => ':Attribute može imati najviše :max karaktera.',
    ],
    'string' => ':Attribute mora biti tekst.',
    'integer' => ':Attribute mora biti ceo broj.',
    'url' => ':Attribute mora biti ispravna adresa.',
    'email' => ':Attribute mora biti ispravna email adresa.',
    'lowercase' => ':Attribute mora biti napisan malim slovima.',
    'confirmed' => 'Potvrda se ne poklapa sa poljem :attribute.',
    'current_password' => 'Lozinka nije tačna.',
    'exists' => ':Attribute ne postoji.',
    'unique' => ':Attribute već postoji.',

    // Posebna poruka za jedno polje: API prima za autora samo novinara ili urednika
    'custom' => [
        'author_id' => [
            'exists' => 'Autor mora biti novinar ili urednik.',
        ],
    ],

    // Imena polja koja se ubacuju umesto :attribute
    'attributes' => [
        'title' => 'naslov',
        'lead' => 'uvod',
        'body' => 'tekst',
        'category_id' => 'kategorija',
        'author_id' => 'autor',
        'tags.*' => 'tag',
        'source_url' => 'link ka izvoru',
        'name' => 'naziv',
        'email' => 'email',
        'password' => 'lozinka',
        'current_password' => 'trenutna lozinka',
        'description' => 'opis',
    ],
];
