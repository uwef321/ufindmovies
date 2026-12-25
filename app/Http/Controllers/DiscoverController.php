<?php

namespace App\Http\Controllers;

use App\Catalog\Catalog;
use App\Data\Filters;
use App\Http\Requests\DiscoverRequest;
use Illuminate\View\View;

class DiscoverController extends Controller
{
    public function index(DiscoverRequest $request, Catalog $catalog): View
    {
        $filters = $request->filters();
        $titles = $catalog->discover($filters);

        return view('discover.index', [
            'filters' => $filters,
            'parameters' => $request->parameters(),
            'genres' => $catalog->genres(),
            'titles' => $titles,
            'hasNextPage' => $titles->isNotEmpty() && $this->hasNextPage($request, $catalog, $filters),
        ]);
    }

    private function hasNextPage(DiscoverRequest $request, Catalog $catalog, Filters $filters): bool
    {
        if ($filters->page >= DiscoverRequest::LAST_PAGE) {
            return false;
        }

        return $catalog->discover($request->filters($filters->page + 1))->isNotEmpty();
    }
}
