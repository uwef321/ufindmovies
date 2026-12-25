<?php

namespace App\Http\Controllers;

use App\Catalog\Catalog;
use App\Data\Title;
use App\Http\Requests\SearchRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class SearchController extends Controller
{
    private const SUGGESTION_COUNT = 6;

    public function index(SearchRequest $request, Catalog $catalog): View
    {
        $term = $request->term();

        return view('search.index', [
            'term' => $term,
            'titles' => $this->matches($catalog, $term),
        ]);
    }

    public function suggestions(SearchRequest $request, Catalog $catalog): JsonResponse
    {
        $suggestions = $this->matches($catalog, $request->term())
            ->take(self::SUGGESTION_COUNT)
            ->map(fn (Title $title): array => [
                'type' => $title->type,
                'id' => $title->id,
                'name' => $title->name,
                'year' => $title->year,
                'url' => $title->url(),
            ])
            ->values();

        return response()->json($suggestions);
    }

    private function matches(Catalog $catalog, string $term): Collection
    {
        return $term === '' ? collect() : $catalog->search($term);
    }
}
