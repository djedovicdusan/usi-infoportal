<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'lead',
        'body',
        'source_url',
        'status',
        'published_at',
        'views',
        'category_id',
        'author_id',
        'editor_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'published_at' => 'datetime',
            'views' => 'integer',
            'category_id' => 'integer',
            'author_id' => 'integer',
            'editor_id' => 'integer',
        ];
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Nacrt sme na pregled tek kad ima naslov, tekst i kategoriju
    public function canBeSubmitted(): bool
    {
        return $this->status === 'draft'
            && filled($this->title)
            && filled($this->body)
            && $this->category_id !== null;
    }

    // Vreme citanja u minutima: 200 reci u minuti, zaokruzeno navise, najmanje 1
    public function readingTime(): int
    {
        $words = preg_split('/\s+/u', $this->body, -1, PREG_SPLIT_NO_EMPTY);

        return max(1, (int) ceil(count($words) / 200));
    }

    // UC2: objava upisuje status, urednika i datum objave (dijagram sekvenci, poruka 11)
    public function publish(User $editor): void
    {
        $this->status = 'published';
        $this->editor_id = $editor->id;
        $this->published_at = now();
        $this->save();
    }
}
