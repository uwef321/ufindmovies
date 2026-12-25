<?php

namespace Tests\Feature\Discover;

use App\Catalog\Catalog;
use App\Data\Title;
use Illuminate\Support\Collection;

trait UsesFakeCatalog
{
    private function useCatalog(int $count = 0, int $pages = 1): FakeCatalog
    {
        $catalog = new FakeCatalog($this->titles($count), $pages);
        $this->app->instance(Catalog::class, $catalog);

        return $catalog;
    }

    private function titles(int $count): Collection
    {
        return Collection::times($count, fn (int $id): Title => new Title(
            id: $id,
            name: "Picture {$id}",
            overview: "The story of picture {$id}.",
            year: 2020,
            runtime: 95,
            rating: 7.5,
            genres: [18 => 'Drama'],
        ));
    }
}
