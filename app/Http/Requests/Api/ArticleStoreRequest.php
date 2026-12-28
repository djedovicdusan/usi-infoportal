<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArticleStoreRequest extends FormRequest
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
            'lead' => ['nullable', 'string', 'max:1000'],
            'body' => ['required', 'string'],
            'source_url' => ['nullable', 'url', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            // API nema prijavu, pa autora zadaje klijent; pisu samo novinar i urednik (dozvola write-articles)
            'author_id' => ['required', 'integer', Rule::exists('users', 'id')->whereIn('role', ['journalist', 'editor'])],
        ];
    }
}
