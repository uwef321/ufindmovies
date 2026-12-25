<?php

namespace App\Data;

final readonly class Filters
{
    public function __construct(
        public string $type = 'movie',
        public ?int $genre = null,
        public ?int $yearFrom = null,
        public ?int $yearTo = null,
        public ?float $minRating = null,
        public ?int $maxRuntime = null,
        public string $sort = 'popular',
        public int $page = 1,
    ) {}
}
