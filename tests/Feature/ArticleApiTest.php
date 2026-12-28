<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// REST API: po jedan test za svaku operaciju na /api/articles i za greske 404, 409 i 422
class ArticleApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_only_published_articles(): void
    {
        $article = Article::factory()->published()->create();
        Article::factory()->create(['status' => 'draft']);

        $response = $this->getJson('/api/articles');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.title', $article->title);
    }

    public function test_show_returns_one_article(): void
    {
        $article = Article::factory()->published()->create();

        $response = $this->getJson("/api/articles/{$article->id}");

        $response->assertStatus(200);
        $response->assertJsonPath('data.id', $article->id);
        $response->assertJsonPath('data.status', 'published');
    }

    public function test_show_returns_404_when_article_does_not_exist(): void
    {
        $response = $this->getJson('/api/articles/999');

        $response->assertStatus(404);
        $response->assertJsonPath('message', 'Članak ne postoji');
    }

    // Klijent ne moze sam da objavi clanak: poslati status se ne upisuje
    public function test_store_creates_draft(): void
    {
        $author = User::factory()->create(['role' => 'journalist']);
        $category = Category::factory()->create();

        $response = $this->postJson('/api/articles', [
            'title' => 'Novi most na Savi',
            'body' => 'Radovi počinju u aprilu.',
            'category_id' => $category->id,
            'author_id' => $author->id,
            'status' => 'published',
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('data.status', 'draft');
        $this->assertDatabaseHas('articles', ['title' => 'Novi most na Savi', 'status' => 'draft']);
    }

    public function test_store_returns_422_when_required_fields_are_missing(): void
    {
        $response = $this->postJson('/api/articles', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['title', 'body', 'category_id', 'author_id']);
        $this->assertDatabaseCount('articles', 0);
    }

    public function test_update_changes_draft(): void
    {
        $article = Article::factory()->create(['status' => 'draft']);

        $response = $this->putJson("/api/articles/{$article->id}", ['title' => 'Izmenjen naslov']);

        $response->assertStatus(200);
        $response->assertJsonPath('data.title', 'Izmenjen naslov');
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'title' => 'Izmenjen naslov']);
    }

    public function test_destroy_deletes_draft(): void
    {
        $article = Article::factory()->create(['status' => 'draft']);

        $response = $this->deleteJson("/api/articles/{$article->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    // Dijagram stanja: objavljen clanak se preko API-ja ne menja i ne brise
    public function test_published_article_cannot_be_changed_or_deleted(): void
    {
        $article = Article::factory()->published()->create(['title' => 'Objavljena vest']);

        $this->putJson("/api/articles/{$article->id}", ['title' => 'Novi naslov'])->assertStatus(409);
        $this->deleteJson("/api/articles/{$article->id}")->assertStatus(409);

        $this->assertDatabaseHas('articles', ['id' => $article->id, 'title' => 'Objavljena vest']);
    }
}
