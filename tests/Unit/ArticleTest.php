<?php

namespace Tests\Unit;

use App\Models\Article;
use PHPUnit\Framework\TestCase;

// Unit testovi: samo metode modela, bez baze i bez pokretanja Laravel-a
class ArticleTest extends TestCase
{
    // UC1: na pregled se salje samo nacrt koji ima naslov, tekst i kategoriju
    public function test_only_complete_draft_can_be_submitted(): void
    {
        $data = ['status' => 'draft', 'title' => 'Novi most', 'body' => 'Tekst vesti', 'category_id' => 1];

        $this->assertTrue((new Article($data))->canBeSubmitted());

        $this->assertFalse((new Article([...$data, 'title' => '']))->canBeSubmitted());
        $this->assertFalse((new Article([...$data, 'body' => '']))->canBeSubmitted());
        $this->assertFalse((new Article([...$data, 'category_id' => null]))->canBeSubmitted());
        $this->assertFalse((new Article([...$data, 'status' => 'published']))->canBeSubmitted());
    }

    // 200 reci u minuti, zaokruzeno navise: granica je izmedju 200 i 201 reci
    public function test_reading_time_is_rounded_up_to_minutes(): void
    {
        $this->assertSame(1, (new Article(['body' => 'Kratka vest']))->readingTime());
        $this->assertSame(1, (new Article(['body' => str_repeat('čaša ', 200)]))->readingTime());
        $this->assertSame(2, (new Article(['body' => str_repeat('čaša ', 201)]))->readingTime());
    }
}
