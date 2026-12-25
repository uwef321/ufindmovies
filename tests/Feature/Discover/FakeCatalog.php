<?php

namespace Tests\Feature\Discover;

use App\Catalog\Catalog;
use App\Data\Filters;
use App\Data\Person;
use App\Data\Title;
use Illuminate\Support\Collection;

class FakeCatalog implements Catalog
{
    public ?Filters $requested = null;

    public function __construct(
        private readonly Collection $titles = new Collection,
        private readonly int $pages = 1,
    ) {}

    public function popular(): Collection
    {
        return $this->titles;
    }

    public function nowPlaying(): Collection
    {
        return $this->titles;
    }

    public function genres(): Collection
    {
        return collect([18 => 'Drama', 35 => 'Comedy']);
    }

    public function discover(Filters $filters): Collection
    {
        $this->requested ??= $filters;

        return $filters->page <= $this->pages ? $this->titles : collect();
    }

    public function search(string $term): Collection
    {
        return $this->titles;
    }

    public function find(string $type, int $id): ?Title
    {
        return null;
    }

    public function similar(string $type, int $id): Collection
    {
        return collect();
    }

    public function people(): Collection
    {
        return collect();
    }

    public function person(int $id): ?Person
    {
        return null;
    }
}
