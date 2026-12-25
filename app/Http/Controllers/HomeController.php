<?php

namespace App\Http\Controllers;

use App\Catalog\Catalog;
use App\Data\Title;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const LISTING_COUNT = 10;

    private const POPULAR_COUNT = 6;

    public function index(Catalog $catalog): View
    {
        $popular = $catalog->popular();
        $playing = $catalog->nowPlaying();
        $lead = $popular->first() ?? $playing->first();
        $listing = $this->without($playing, collect([$lead]))->take(self::LISTING_COUNT);

        return view('home.index', [
            'lead' => $lead,
            'nowPlaying' => $listing,
            'popular' => $this->without($popular, $listing->concat([$lead]))->take(self::POPULAR_COUNT),
            'genres' => $catalog->genres(),
        ]);
    }

    private function without(Collection $titles, Collection $shown): Collection
    {
        $urls = $shown->filter()->map(fn (Title $title): string => $title->url());

        return $titles->reject(fn (Title $title): bool => $urls->contains($title->url()))->values();
    }
}
