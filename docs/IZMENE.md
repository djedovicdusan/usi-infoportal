# Primeri čestih izmena

Redosled rada je uvek isti i opisan je u [README fajlu](../README.md#kako-se-dodaje-izmena): nova grana, test koji još ne prolazi, izmena koda, svi testovi, Pint, commit i push.

Ovde su primeri. Za svaki je dat test, poruka koju test daje pre izmene i sama izmena.

| Izmena | Glavni fajl |
|---|---|
| [1. Nova ruta za postojeću metodu](#1-nova-ruta-za-postojeću-metodu) | `routes/api.php` |
| [2. Zaglavlje u odgovoru](#2-zaglavlje-u-odgovoru) | `app/Http/Controllers/Api/ArticleController.php` |
| [3. Novo polje u JSON odgovoru](#3-novo-polje-u-json-odgovoru) | `app/Http/Resources/Api/ArticleResource.php` |
| [4. Nova metoda kontrolera](#4-nova-metoda-kontrolera) | `Api/ArticleController.php` i `routes/api.php` |
| [5. Filter liste](#5-filter-liste) | `Api/ArticleController.php` |
| [6. Pravilo validacije](#6-pravilo-validacije) | `app/Http/Requests/Api/ArticleStoreRequest.php` |
| [7. Izmena na stranici](#7-izmena-na-stranici) | `resources/views` |
| [8. Metoda modela i unit test](#8-metoda-modela-i-unit-test) | `app/Models/Article.php` |
| [Provere i podaci u testovima](#provere-i-podaci-u-testovima) | `tests/Feature` |

Test pravi komanda `php artisan make:test NazivTest`. Na početak klase ide `use RefreshDatabase;`, a na vrh fajla modeli koji se koriste:

```php
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
```

## 1. Nova ruta za postojeću metodu

Test:

```php
public function test_vesti_returns_published_articles(): void
{
    Article::factory()->published()->count(3)->create();

    $response = $this->getJson('/api/vesti');

    $response->assertStatus(200);
    $response->assertJsonCount(3, 'data');
}
```

Pre izmene: `Expected response status code [200] but received 404.`

Izmena, na kraju fajla `routes/api.php`:

```php
Route::get('/vesti', [ArticleController::class, 'index']);
Route::get('/vesti/{article}', [ArticleController::class, 'show']);
```

Rute iz ovog fajla same dobijaju prefiks `/api`, pa su adrese `/api/vesti` i `/api/vesti/1`. Provera: `php artisan route:list --path=api`.

## 2. Zaglavlje u odgovoru

Primer za listu članaka je u README fajlu. Ovo je primer za jedan članak.

Test:

```php
public function test_show_has_status_header(): void
{
    $article = Article::factory()->published()->create();

    $response = $this->getJson("/api/articles/{$article->id}");

    $response->assertStatus(200);
    $response->assertHeader('X-Status', 'published');
}
```

Pre izmene: `Header [X-Status] not present on response.`

Izmena metode `show` u `Api/ArticleController.php`:

```php
public function show(Request $request, Article $article): JsonResponse
{
    return (new ArticleResource($article))->response()->header('X-Status', $article->status);
}
```

`response()` pretvara resurs u HTTP odgovor, pa se menja i povratni tip u `JsonResponse`. Ako tip ostane `ArticleResource`, odgovor je 500. Zaglavlje je uvek tekst, pa se broj pretvara: `(string) $broj`.

## 3. Novo polje u JSON odgovoru

Test:

```php
public function test_article_contains_category_name(): void
{
    $category = Category::factory()->create(['name' => 'Sport']);
    $article = Article::factory()->published()->create(['category_id' => $category->id]);

    $response = $this->getJson("/api/articles/{$article->id}");

    $response->assertStatus(200);
    $response->assertJsonPath('data.category_name', 'Sport');
}
```

Pre izmene: `Failed asserting that null is identical to 'Sport'.`

Izmena u `ArticleResource.php`, novi red u nizu:

```php
'category_name' => $this->category->name,
```

`$this->category` je veza iz modela Article. Polje se pojavljuje svuda gde se koristi `ArticleResource`: u listi, kod jednog članka i posle upisa. Da lista ne bi slala po jedan upit za svaku kategoriju, u metodi `index` se dodaje `Article::with('category')->where(...)`.

## 4. Nova metoda kontrolera

Test:

```php
public function test_latest_returns_newest_published_article(): void
{
    Article::factory()->published()->create(['published_at' => now()->subDay()]);
    $newest = Article::factory()->published()->create(['published_at' => now()]);
    Article::factory()->create(['status' => 'draft']);

    $response = $this->getJson('/api/articles/latest');

    $response->assertStatus(200);
    $response->assertJsonPath('data.id', $newest->id);
}
```

Pre izmene: `Expected response status code [200] but received 404.`

Izmena, nova metoda u `Api/ArticleController.php`:

```php
// GET /api/articles/latest: najnoviji objavljen clanak
public function latest(): ArticleResource
{
    $article = Article::where('status', 'published')
        ->latest('published_at')
        ->latest('id')
        ->firstOrFail();

    return new ArticleResource($article);
}
```

i ruta u `routes/api.php`, **iznad** `Route::apiResource(...)`:

```php
Route::get('/articles/latest', [ArticleController::class, 'latest']);
```

Rute se proveravaju redom. Da je ova ispod, `/articles/{article}` bi reč `latest` shvatila kao id članka i vratila 404.

## 5. Filter liste

Test:

```php
public function test_index_filters_by_category(): void
{
    $article = Article::factory()->published()->create();
    Article::factory()->published()->create();

    $response = $this->getJson("/api/articles?category={$article->category_id}");

    $response->assertStatus(200);
    $response->assertJsonCount(1, 'data');
    $response->assertJsonPath('data.0.id', $article->id);
}
```

Pre izmene: `Failed asserting that actual size 2 matches expected size 1.`

Izmena upita u metodi `index` u `Api/ArticleController.php`:

```php
$articles = Article::where('status', 'published')
    ->when($request->integer('category'), fn ($query, $id) => $query->where('category_id', $id))
    ->latest('published_at')
    ->latest('id')
    ->paginate(20)
    ->withQueryString();
```

`when` dodaje uslov samo ako je parametar poslat, pa `/api/articles` i dalje vraća sve. `withQueryString` čuva filter u linkovima za sledeću stranu.

## 6. Pravilo validacije

Test:

```php
public function test_store_rejects_short_title(): void
{
    $response = $this->postJson('/api/articles', [
        'title' => 'Most',
        'body' => 'Radovi počinju u aprilu.',
        'category_id' => Category::factory()->create()->id,
        'author_id' => User::factory()->create(['role' => 'journalist'])->id,
    ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors(['title']);
    $this->assertDatabaseCount('articles', 0);
}
```

Pre izmene: `Expected response status code [422] but received 201.`

Izmena reda za naslov u `app/Http/Requests/Api/ArticleStoreRequest.php`:

```php
'title' => ['required', 'string', 'min:5', 'max:200'],
```

Isto pravilo za izmenu članka je u `ArticleUpdateRequest.php`. Forme na portalu imaju svoje klase, u `app/Http/Requests`.

## 7. Izmena na stranici

Test:

```php
public function test_review_page_shows_number_of_articles(): void
{
    $editor = User::factory()->create(['role' => 'editor']);
    Article::factory()->count(2)->create(['status' => 'in_review']);

    $response = $this->actingAs($editor)->get('/redakcija/na-pregledu');

    $response->assertStatus(200);
    $response->assertSee('Čeka pregled: 2');
}
```

Pre izmene: `To contain: Čeka pregled: 2`, ispod dela HTML-a stranice.

Izmena u `resources/views/article/review.blade.php`, iznad reda `@if ($articles->isEmpty())`:

```blade
<p class="mb-4 text-gray-600">Čeka pregled: {{ $articles->count() }}</p>
```

`$articles` šalje metoda `review` u `ArticleController`. Naziv stranice i podaci za nju su u pozivu `view('article.review', [...])`.

## 8. Metoda modela i unit test

Unit test proverava samo jednu klasu, bez baze i bez HTTP zahteva. Pravi ga komanda `php artisan make:test NazivTest --unit`.

Test, ceo fajl `tests/Unit/NazivTest.php`:

```php
<?php

namespace Tests\Unit;

use App\Models\Article;
use PHPUnit\Framework\TestCase;

class NazivTest extends TestCase
{
    public function test_article_knows_if_it_is_published(): void
    {
        $this->assertTrue((new Article(['status' => 'published']))->isPublished());
        $this->assertFalse((new Article(['status' => 'draft']))->isPublished());
    }
}
```

Pre izmene: `Call to a member function connection() on null`. Metoda `isPublished` još ne postoji, pa Eloquent poziv prosleđuje upitu nad bazom, a unit test nema bazu.

Izmena, nova metoda u `app/Models/Article.php`:

```php
// Objavljen clanak vide svi posetioci portala
public function isPublished(): bool
{
    return $this->status === 'published';
}
```

## Provere i podaci u testovima

| Šta se proverava | Kako |
|---|---|
| statusni kod | `$response->assertStatus(200)` |
| zaglavlje | `$response->assertHeader('X-Total', '0')` |
| vrednost u JSON-u | `$response->assertJsonPath('data.0.title', 'Novi most')` |
| broj elemenata u listi | `$response->assertJsonCount(3, 'data')` |
| greška validacije | `$response->assertJsonValidationErrors(['title'])` |
| tekst na stranici | `$response->assertSee('Novi most')`, `$response->assertDontSee('Nacrt')` |
| preusmerenje i poruka | `$response->assertRedirect('/redakcija/na-pregledu')`, `$response->assertSessionHas('poruka', 'Članak je objavljen')` |
| red u tabeli | `$this->assertDatabaseHas('articles', ['status' => 'draft'])`, `assertDatabaseMissing`, `assertDatabaseCount` |

| Šta je potrebno testu | Kako |
|---|---|
| nacrt | `Article::factory()->create()` |
| objavljen članak | `Article::factory()->published()->create()` |
| članak sa zadatim poljima | `Article::factory()->create(['status' => 'in_review', 'title' => 'Novi most'])` |
| više članaka | `Article::factory()->published()->count(3)->create()` |
| prijavljen urednik | `$this->actingAs(User::factory()->create(['role' => 'editor']))->get('/redakcija/na-pregledu')` |
| slanje podataka | `$this->postJson('/api/articles', [...])`, `putJson`, `patchJson`, `deleteJson` |
