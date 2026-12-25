<?php

namespace App\Catalog\Tmdb;

use App\Data\Filters;

class TmdbDiscoverQuery
{
    private const LAST_PAGE = 500;

    private const TRUSTED_VOTES = 200;

    public function __construct(private readonly TmdbGenres $genres) {}

    public function build(Filters $filters): array
    {
        $date = $filters->type === 'tv' ? 'first_air_date' : 'primary_release_date';

        return array_filter([
            'include_adult' => 'false',
            'page' => max(1, min($filters->page, self::LAST_PAGE)),
            'sort_by' => $this->sort($filters->sort, $date),
            'with_genres' => $filters->genre ? $this->genres->query($filters->type, $filters->genre) : null,
            "{$date}.gte" => $filters->yearFrom ? "{$filters->yearFrom}-01-01" : null,
            "{$date}.lte" => $this->latestDate($filters),
            'vote_average.gte' => $filters->minRating,
            'vote_count.gte' => $this->minimumVotes($filters),
            'with_runtime.gte' => $filters->maxRuntime ? 1 : null,
            'with_runtime.lte' => $filters->maxRuntime,
        ], fn (mixed $value): bool => $value !== null);
    }

    private function sort(string $sort, string $date): string
    {
        return match ($sort) {
            'rating' => 'vote_average.desc',
            'newest' => "{$date}.desc",
            default => 'popularity.desc',
        };
    }

    private function latestDate(Filters $filters): ?string
    {
        $latest = $filters->yearTo ? "{$filters->yearTo}-12-31" : null;

        return $filters->sort === 'newest'
            ? min($latest ?? today()->toDateString(), today()->toDateString())
            : $latest;
    }

    private function minimumVotes(Filters $filters): ?int
    {
        return match (true) {
            $filters->sort === 'rating' || $filters->minRating !== null => self::TRUSTED_VOTES,
            $filters->sort === 'newest' => 5,
            default => null,
        };
    }
}
