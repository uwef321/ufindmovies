<?php

namespace App\Moods;

use App\Data\Filters;
use App\Data\Title;

final readonly class MoodAnswers
{
    private const MIN_RATING = 6.5;

    public function __construct(
        public Feeling $feeling,
        public Company $company,
        public Time $time,
    ) {}

    public function filters(): array
    {
        return array_map(fn (int $genre): Filters => new Filters(
            type: $this->time->type(),
            genre: $genre,
            minRating: self::MIN_RATING,
            maxRuntime: $this->time->maxRuntime(),
        ), $this->genres());
    }

    public function looserFilters(): array
    {
        return array_map(
            fn (int $genre): Filters => new Filters(type: $this->time->type(), genre: $genre),
            $this->genres(),
        );
    }

    public function companyFilters(): array
    {
        return array_map(fn (int $genre): Filters => new Filters(
            type: $this->time->type(),
            genre: $genre,
            maxRuntime: $this->time->maxRuntime(),
        ), $this->company->favourites());
    }

    public function allows(Title $title): bool
    {
        return array_intersect_key($title->genres, array_flip($this->company->avoids())) === [];
    }

    private function genres(): array
    {
        return array_values(array_diff($this->feeling->genres(), $this->company->avoids()));
    }
}
