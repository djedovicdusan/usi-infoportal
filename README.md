# InfoPortal

[![CI](https://github.com/djedovicdusan/usi-infoportal/actions/workflows/ci.yml/badge.svg)](https://github.com/djedovicdusan/usi-infoportal/actions/workflows/ci.yml)

InfoPortal je portal vesti sa uredničkim tokom objave:

- **novinar** piše članak, čuva ga kao nacrt i šalje na pregled;
- **urednik** ga objavljuje ili vraća na doradu, odobrava komentare i uređuje kategorije i tagove;
- **čitalac** čita objavljene članke i ostavlja komentare.

Objavljeni članci dostupni su i drugim aplikacijama, preko REST API-ja.

Projekat iz predmeta Uvod u softversko inženjerstvo, Računarski fakultet, 2026/2027. godina.

**Sadržaj:** [Potrebni alati](#potrebni-alati) · [Pokretanje](#pokretanje-windows-i-xampp) · [Docker](#pokretanje-u-docker-u-laravel-sail) · [Demo nalozi](#demo-nalozi) · [Testovi i stil koda](#testovi-i-stil-koda) · [REST API](#rest-api) · [Kako se dodaje izmena](#kako-se-dodaje-izmena) · [Struktura projekta](#struktura-projekta) · [Ako nešto stane](#ako-nešto-stane) · [Licenca](#licenca)

## Potrebni alati

| Alat | Verzija | Provera |
|---|---|---|
| PHP | 8.2 ili novija | `php -v` |
| Composer | 2 | `composer -V` |
| Node.js | 20.19 ili novija iz grane 20, odnosno 22.12 i novije | `node -v` |
| MySQL ili MariaDB | MySQL 8 ili MariaDB 10.4 (u XAMPP-u) | XAMPP Control Panel |
| Git | 2.23 ili novija | `git --version` |

Na Windows-u PHP i MariaDB dolaze sa XAMPP-om, a komande se kucaju u **Git Bash-u**.

Glavne zavisnosti: Laravel 12, Laravel Breeze (prijava i registracija), Tailwind CSS i Alpine.js (izgled), Vite (priprema CSS-a i JavaScript-a), PHPUnit 11 (testovi), Laravel Pint (stil koda) i Laravel Blueprint (generisanje koda iz `draft.yaml`). Tačne verzije zaključane su u fajlovima `composer.lock` i `package-lock.json`.

## Pokretanje (Windows i XAMPP)

1. U XAMPP Control Panel-u, u redu **MySQL**, kliknite **Start**. Apache nije potreban.
2. Preuzmite projekat:

   ```bash
   git clone https://github.com/djedovicdusan/usi-infoportal.git
   cd usi-infoportal
   ```

3. Instalirajte PHP zavisnosti:

   ```bash
   composer install
   ```

4. Napravite `.env` i ključ aplikacije:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   `.env` je već podešen za XAMPP: baza `infoportal` na adresi `127.0.0.1`, korisnik `root` bez lozinke. Ako je na vašem računaru drugačije, promenite redove koji počinju sa `DB_`.

5. Napravite bazu, tabele i početne podatke (80 članaka, 5 korisnika, komentari):

   ```bash
   php artisan migrate:fresh --seed --force
   ```

   Zbog opcije `--force` Laravel sam napravi bazu ako ne postoji. Ista komanda kasnije vraća bazu na početne podatke.

6. Pripremite CSS i JavaScript:

   ```bash
   npm ci
   npm run build
   ```

7. Pokrenite aplikaciju i otvorite http://127.0.0.1:8000:

   ```bash
   php artisan serve
   ```

**Kraći put:** posle koraka 2 komanda `composer run setup` uradi korake 3–6 odjednom.

**Zaustavljanje:** Ctrl+C u terminalu u kome radi `php artisan serve`, pa **Stop** u redu MySQL u XAMPP-u.

## Pokretanje u Docker-u (Laravel Sail)

Za računar na kome postoji Docker, a nema PHP-a (na primer za razvoj na Mac-u):

```bash
git clone https://github.com/djedovicdusan/usi-infoportal.git
cd usi-infoportal
cp .env.example .env
```

U fajlu `.env` promenite ova četiri reda:

```
APP_URL=http://localhost
DB_HOST=mysql
DB_USERNAME=sail
DB_PASSWORD=password
```

Zatim:

```bash
docker run --rm -v "$(pwd):/var/www/html" -w /var/www/html laravelsail/php84-composer:latest composer install
./vendor/bin/sail up -d --wait
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate:fresh --seed
./vendor/bin/sail npm ci
./vendor/bin/sail npm run build
```

Aplikacija je na adresi http://localhost. Zaustavlja se komandom `./vendor/bin/sail stop`. Sve ostale komande iz ovog fajla kucaju se sa `./vendor/bin/sail` ispred, na primer `./vendor/bin/sail artisan test`.

## Demo nalozi

Lozinka za sve naloge je `password`.

| Uloga | Email | Ime |
|---|---|---|
| Urednik | `jelena@infoportal.test` | Jelena Marković |
| Novinar | `marko@infoportal.test` | Marko Ilić |
| Novinar | `milica@infoportal.test` | Milica Nikolić |
| Čitalac | `ana@infoportal.test` | Ana Petrović |
| Čitalac | `stefan@infoportal.test` | Stefan Jovanović |

## Testovi i stil koda

| Komanda | Šta radi |
|---|---|
| `php artisan test` | pokreće sve testove |
| `php artisan test --testsuite=Unit` | samo unit testove |
| `php artisan test --filter=PublishArticleTest` | samo testove iz jednog fajla |
| `php artisan test --filter=test_editor_publishes_article` | samo jedan test |
| `vendor/bin/pint --test` | proverava stil koda, ništa ne menja |
| `vendor/bin/pint` | ispravlja stil koda |

Testovi koriste SQLite bazu u memoriji (`phpunit.xml`), pa ne menjaju podatke aplikacije.

GitHub Actions pokreće testove i proveru stila za svaki push, na svim granama, i za svaki pull request (`.github/workflows/ci.yml`).

## REST API

| Metoda i adresa | Namena | Status |
|---|---|---|
| `GET /api/articles` | objavljeni članci, najnoviji prvi, 20 po strani (`?page=2`) | 200 |
| `GET /api/articles/{id}` | jedan članak | 200, 404 |
| `POST /api/articles` | novi članak, uvek kao nacrt | 201, 422 |
| `PUT` ili `PATCH /api/articles/{id}` | izmena nacrta ili članka na pregledu | 200, 404, 409, 422 |
| `DELETE /api/articles/{id}` | brisanje nacrta ili arhiviranog članka | 204, 404, 409 |

- **404:** članak ne postoji.
- **409:** status članka ne dozvoljava izmenu ili brisanje, na primer članak je objavljen.
- **422:** podaci nisu ispravni; polje `errors` opisuje grešku za svako polje.

Članak preko API-ja ne može da se objavi, jer objava pripada uredniku. API ne traži prijavu, zato što aplikacija radi samo u lokalnom razvojnom okruženju. Pre javnog postavljanja rute za upis treba zaštititi tokenom (Laravel Sanctum).

Primeri, dok radi `php artisan serve` (u Sail-u bez `:8000`, sa `localhost`):

```bash
curl -i http://127.0.0.1:8000/api/articles
curl -i http://127.0.0.1:8000/api/articles/7
curl -i -X POST http://127.0.0.1:8000/api/articles -H "Content-Type: application/json" -d '{"title":"Novi most na Savi","body":"Radovi traju godinu dana.","category_id":1,"author_id":2}'
curl -i -X PUT http://127.0.0.1:8000/api/articles/81 -H "Content-Type: application/json" -d '{"title":"Izmenjen naslov"}'
curl -i -X DELETE http://127.0.0.1:8000/api/articles/81
```

Broj `81` je `id` iz odgovora na `POST`. Opcija `-i` prikazuje i statusni kod i zaglavlja.

## Kako se dodaje izmena

Izmene se rade na posebnoj grani, a `main` uvek ostaje ispravan. Primeri čestih izmena, svaki sa testom, nalaze se u fajlu [docs/IZMENE.md](docs/IZMENE.md): nova ruta, zaglavlje, polje u JSON-u, nova metoda, filter, validacija i stranica.

Ako na računaru Git još nije podešen, upišite ime i email samo za ovaj projekat:

```bash
git config user.name "Ime Prezime"
git config user.email "adresa@example.com"
```

1. Napravite granu:

   ```bash
   git switch -c naziv-grane
   ```

2. Napišite test za novo ponašanje. Komanda pravi fajl `tests/Feature/NazivTest.php`:

   ```bash
   php artisan make:test NazivTest
   ```

   ```php
   <?php

   namespace Tests\Feature;

   use Illuminate\Foundation\Testing\RefreshDatabase;
   use Tests\TestCase;

   class NazivTest extends TestCase
   {
       use RefreshDatabase;

       public function test_index_has_total_header(): void
       {
           $response = $this->getJson('/api/articles');

           $response->assertStatus(200);
           $response->assertHeader('X-Total', '0');
       }
   }
   ```

   `RefreshDatabase` pre testa napravi prazne tabele, zato je ovde ukupan broj članaka 0. Gotovi primeri testova su u fajlovima `tests/Feature/ArticleApiTest.php` (API) i `tests/Feature/PublishArticleTest.php` (prijavljen korisnik i forma).

3. Pokrenite test. Pre izmene koda on ne prolazi, a poruka pokazuje razlog:

   ```bash
   php artisan test --filter=NazivTest
   ```

4. Izmenite kod dok test ne prođe. Za ovaj primer, u `app/Http/Controllers/Api/ArticleController.php`:

   ```php
   public function index(Request $request): JsonResponse
   {
       $articles = Article::where('status', 'published')
           ->latest('published_at')
           ->latest('id')
           ->paginate(20);

       return (new ArticleCollection($articles))->response()->header('X-Total', (string) $articles->total());
   }
   ```

5. Pokrenite sve testove, sredite stil koda i pošaljite granu:

   ```bash
   php artisan test
   vendor/bin/pint
   git add .
   git commit -m "Add total header"
   git push -u origin naziv-grane
   ```

6. Na kartici **Actions** na GitHub-u proverite da su poslovi „Testovi” i „Provera stila koda (Pint)” zeleni, pa spojite granu u `main`.

Spisak svih ruta sa kontrolerima daje `php artisan route:list --except-vendor`, a samo API ruta `php artisan route:list --path=api`.

## Struktura projekta

| Putanja | Šta sadrži |
|---|---|
| `draft.yaml` | Blueprint specifikacija modela i kontrolera |
| `routes/web.php`, `routes/api.php` | rute portala i redakcije, rute API-ja |
| `app/Http/Controllers` | `PortalController` (javni deo), `ArticleController`, `CommentController`, `CategoryController`, `TagController` (redakcija), `Api/ArticleController` (API) |
| `app/Http/Requests` | pravila validacije |
| `app/Http/Resources/Api` | oblik JSON odgovora |
| `app/Models` | `User`, `Article`, `Category`, `Tag`, `Comment` |
| `app/Providers/AppServiceProvider.php` | dozvole po ulogama (Gate) |
| `database/migrations`, `database/seeders`, `database/factories` | tabele, početni podaci i podaci za testove |
| `resources/views` | Blade šabloni |
| `lang/sr`, `lang/sr.json` | poruke na srpskom |
| `tests/Unit`, `tests/Feature` | automatizovani testovi |
| `docs/IZMENE.md` | primeri čestih izmena, sa testovima |
| `.github/workflows/ci.yml` | GitHub Actions |

## Ako nešto stane

| Poruka | Rešenje |
|---|---|
| `SQLSTATE[HY000] [2002]` | MySQL nije pokrenut: **Start** u XAMPP Control Panel-u |
| `Access denied for user` | u `.env` promenite `DB_USERNAME` i `DB_PASSWORD` |
| `The zip extension and unzip/7z commands are both missing` | komandu pokrenite u Git Bash-u, a ne u PowerShell-u |
| `Vite manifest not found` | nedostaje `npm run build` |
| `Vite requires Node.js version 20.19+` ili `does not provide an export named 'styleText'` | Node.js je star; ispod tabele je kako se noviji koristi bez instalacije |
| `npm ci` prijavi grešku | `npm install`, a zatim `git checkout package-lock.json` da se ne pošalje izmena tog fajla |
| `No application encryption key has been specified` | nedostaje `php artisan key:generate` |
| `could not find driver` (pri testovima) | u `php.ini` obrišite `;` ispred `extension=pdo_sqlite` |
| `Address already in use` | port 8000 je zauzet: `php artisan serve --port=8001` |

Noviji Node.js bez instalacije (Windows, Git Bash, u folderu projekta). Važi samo za otvoreni prozor:

```bash
curl -o ../node.zip https://nodejs.org/dist/v22.24.0/node-v22.24.0-win-x64.zip
unzip -q ../node.zip -d ..
export PATH="$(cd .. && pwd)/node-v22.24.0-win-x64:$PATH"
npm ci
npm run build
```

## Podaci

Naslovi, uvodi, kategorije, tagovi i linkovi 80 članaka preuzeti su sa portala [n1info.rs](https://n1info.rs) i služe samo kao primer podataka. Pun tekst se ne čuva, već umesto njega stoji link do originala. InfoPortal nije povezan sa portalom N1.

## Licenca

Izvorni kod je pod [MIT licencom](LICENSE).
