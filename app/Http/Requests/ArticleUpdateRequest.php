<?php

namespace App\Http\Requests;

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
            'lead' => ['nullable', 'string', 'max:1000'],
            'body' => ['required', 'string'],
            'source_url' => ['nullable', 'url', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            // Tagovi su polja za cekiranje: niz id-jeva iz tabele tags
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ];
    }
}
