<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
{
    protected $redirectRoute = 'search';

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'q.*' => 'Search for a title of up to 100 characters.',
        ];
    }

    public function term(): string
    {
        return $this->validated('q') ?? '';
    }
}
