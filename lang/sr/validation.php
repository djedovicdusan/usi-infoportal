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
    'url' => ':Attribute mora biti ispravna adresa.',
    'exists' => ':Attribute ne postoji.',
    'unique' => ':Attribute već postoji.',

    // Imena polja koja se ubacuju umesto :attribute
    'attributes' => [
        'title' => 'naslov',
        'lead' => 'uvod',
        'body' => 'tekst',
        'category_id' => 'kategorija',
        'tags.*' => 'tag',
        'source_url' => 'link ka izvoru',
        'name' => 'naziv',
        'description' => 'opis',
    ],
];
