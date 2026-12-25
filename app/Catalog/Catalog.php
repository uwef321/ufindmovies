<?php

namespace App\Catalog;

use App\Data\Filters;
use App\Data\Person;
use App\Data\Title;
use Illuminate\Support\Collection;

interface Catalog
{
    public function popular(): Collection;

    public function nowPlaying(): Collection;

    public function genres(): Collection;

    public function discover(Filters $filters): Collection;

    public function search(string $term): Collection;

    public function find(string $type, int $id): ?Title;

    public function similar(string $type, int $id): Collection;

    public function people(): Collection;

    public function person(int $id): ?Person;
}
