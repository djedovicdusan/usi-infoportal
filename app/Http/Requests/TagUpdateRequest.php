<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TagUpdateRequest extends FormRequest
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
        // Naziv mora biti jedinstven, ali se ne poredi sa samim redom koji se menja
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('tags', 'name')->ignore($this->route('tag'))],
        ];
    }
}
