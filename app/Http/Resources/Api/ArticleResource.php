<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'lead' => $this->lead,
            'body' => $this->body,
            'source_url' => $this->source_url,
            'status' => $this->status,
            'published_at' => $this->published_at,
            'views' => $this->views,
            'reading_time' => $this->readingTime(),
            'category_id' => $this->category_id,
            'author_id' => $this->author_id,
            'editor_id' => $this->editor_id,
        ];
    }
}
