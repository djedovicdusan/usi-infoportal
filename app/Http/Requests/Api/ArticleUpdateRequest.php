<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class ArticleUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'lead' => ['nullable', 'string'],
            'body' => ['required', 'string'],
            'source_url' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,in_review,published,archived'],
            'published_at' => ['nullable'],
            'views' => ['required', 'integer', 'gt:0'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'author_id' => ['required', 'integer', 'exists:users,id'],
            'editor_id' => ['nullable', 'integer', 'exists:editors,id'],
        ];
    }
}
