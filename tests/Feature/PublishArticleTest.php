<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Referentni slucaj upotrebe: UC2 Objavljivanje clanka
class PublishArticleTest extends TestCase
{
    use RefreshDatabase;

    // Glavni tok: urednik objavi clanak i on se pojavi na naslovnoj strani
    public function test_editor_publishes_article(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $article = Article::factory()->create(['status' => 'in_review']);

        $response = $this->actingAs($editor)->patch("/redakcija/clanci/{$article->id}/objavi");

        $response->assertRedirect("/redakcija/clanci/{$article->id}");
        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'status' => 'published',
            'editor_id' => $editor->id,
        ]);
        $this->assertNotNull($article->fresh()->published_at);
        $this->get('/')->assertSee($article->title);
    }

    // Alternativni tok: clanak se vraca novinaru na doradu
    public function test_editor_returns_article_to_draft(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $article = Article::factory()->create(['status' => 'in_review']);

        $response = $this->actingAs($editor)->patch("/redakcija/clanci/{$article->id}/vrati");

        $response->assertRedirect('/redakcija/na-pregledu');
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'status' => 'draft']);
    }

    // Alternativni tok: clanak vise nije na pregledu
    public function test_article_not_in_review_cannot_be_published(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $article = Article::factory()->create(['status' => 'draft']);

        $response = $this->actingAs($editor)->patch("/redakcija/clanci/{$article->id}/objavi");

        $response->assertRedirect('/redakcija/na-pregledu');
        $response->assertSessionHas('greska', 'Članak više nije na pregledu');
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'status' => 'draft']);
    }

    // Novinar nema dozvolu publish-articles, pa dobija 403
    public function test_journalist_cannot_publish_article(): void
    {
        $journalist = User::factory()->create(['role' => 'journalist']);
        $article = Article::factory()->create(['status' => 'in_review']);

        $response = $this->actingAs($journalist)->patch("/redakcija/clanci/{$article->id}/objavi");

        $response->assertStatus(403);
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'status' => 'in_review']);
    }
}
