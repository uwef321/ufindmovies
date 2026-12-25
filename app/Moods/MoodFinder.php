<?php

namespace App\Moods;

use App\Catalog\Catalog;
use App\Data\Filters;
use App\Data\Title;
use Illuminate\Support\Collection;

final readonly class MoodFinder
{
    private const PICKS = 3;

    public function __construct(
        private Catalog $catalog,
        private ReasonWriter $reasons,
    ) {}

    public function picks(MoodAnswers $answers): Collection
    {
        $exact = $this->matching($answers->filters(), $answers);

        return $this->fillUp($exact, $answers)
            ->take(self::PICKS)
            ->values()
            ->map(fn (Title $title, int $position): Pick => new Pick(
                $title,
                $this->reasons->write($title, $answers, $position),
                $exact->contains(fn (Title $match): bool => $this->key($match) === $this->key($title)),
            ));
    }

    private function fillUp(Collection $titles, MoodAnswers $answers): Collection
    {
        $fallbacks = [
            fn (): Collection => $this->matching($answers->looserFilters(), $answers),
            fn (): Collection => $this->matching($answers->companyFilters(), $answers),
            fn (): Collection => $this->catalog->popular()->filter($answers->allows(...)),
        ];

        foreach ($fallbacks as $fallback) {
            if ($titles->count() >= self::PICKS) {
                break;
            }

            $titles = $titles->concat($fallback())->unique($this->key(...));
        }

        return $titles;
    }

    private function matching(array $filters, MoodAnswers $answers): Collection
    {
        $favourites = array_flip($answers->company->favourites());

        return collect($filters)
            ->flatMap(fn (Filters $filter): Collection => $this->catalog->discover($filter)
                ->values()
                ->map(fn (Title $title, int $rank): array => [
                    'title' => $title,
                    'rank' => $rank,
                    'suits' => count(array_intersect_key($title->genres, $favourites)),
                ]))
            ->sortBy([['suits', 'desc'], ['rank', 'asc']])
            ->pluck('title')
            ->filter($answers->allows(...))
            ->unique($this->key(...))
            ->values();
    }

    private function key(Title $title): string
    {
        return "{$title->type}:{$title->id}";
    }
}
