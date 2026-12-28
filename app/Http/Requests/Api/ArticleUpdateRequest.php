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
        // sometimes: proverava se samo polje koje je poslato, pa moze da se menja i samo naslov
        return [
            'title' => ['sometimes', 'required', 'string', 'max:200'],
            'lead' => ['nullable', 'string', 'max:1000'],
            'body' => ['sometimes', 'required', 'string'],
            'source_url' => ['nullable', 'url', 'max:255'],
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
        ];
    }
}
