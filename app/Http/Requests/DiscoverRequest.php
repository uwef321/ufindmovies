<?php

namespace App\Http\Requests;

use App\Catalog\Catalog;
use App\Data\Filters;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class DiscoverRequest extends FormRequest
{
    public const LAST_PAGE = 500;

    public function rules(Catalog $catalog): array
    {
        $lastYear = now()->year + 5;

        return [
            'type' => ['nullable', 'string', Rule::in(['movie', 'tv'])],
            'genre' => ['nullable', 'integer', Rule::in($catalog->genres()->keys())],
            'year_from' => ['nullable', 'integer', "between:1900,{$lastYear}"],
            'year_to' => [
                'nullable',
                'integer',
                "between:1900,{$lastYear}",
                Rule::when($this->filled('year_from'), 'gte:year_from'),
            ],
            'min_rating' => ['nullable', 'numeric', 'between:0,10'],
            'max_runtime' => ['nullable', 'integer', 'between:1,600'],
            'sort' => ['nullable', 'string', Rule::in(['popular', 'rating', 'newest'])],
            'page' => ['nullable', 'integer', 'between:1,'.self::LAST_PAGE],
        ];
    }

    public function messages(): array
    {
        return [
            'genre.*' => 'Pick a genre from the list.',
            'year_from.*' => 'Enter a first year from 1900 onwards.',
            'year_to.gte' => 'The last year must be the same as or after the first.',
            'year_to.*' => 'Enter a last year from 1900 onwards.',
            'min_rating.*' => 'Pick a rating between 0 and 10.',
            'max_runtime.*' => 'Pick a length of up to 600 minutes.',
        ];
    }

    public function filters(?int $page = null): Filters
    {
        return new Filters(
            type: $this->validated('type') ?? 'movie',
            genre: $this->validated('genre'),
            yearFrom: $this->validated('year_from'),
            yearTo: $this->validated('year_to'),
            minRating: $this->validated('min_rating'),
            maxRuntime: $this->validated('max_runtime'),
            sort: $this->validated('sort') ?? 'popular',
            page: $page ?? $this->validated('page') ?? 1,
        );
    }

    public function parameters(): array
    {
        return Arr::whereNotNull(Arr::except($this->validated(), 'page'));
    }

    protected function getRedirectUrl(): string
    {
        $validator = $this->getValidatorInstance();

        return route('discover', Arr::only($validator->valid(), array_keys($validator->getRules())));
    }
}
