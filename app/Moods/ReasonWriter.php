<?php

namespace App\Moods;

use App\Data\CastMember;
use App\Data\Title;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

final class ReasonWriter
{
    private const TWO_HOURS = 120;

    public function write(Title $title, MoodAnswers $answers, int $position): string
    {
        return $this->compromise($title, $answers) ?? $this->match($title, $answers, $position);
    }

    private function compromise(Title $title, MoodAnswers $answers): ?string
    {
        $maxRuntime = $answers->time->maxRuntime();

        return match (true) {
            $title->type !== $answers->time->type() => $title->type === 'tv' ? 'A show rather than a film.' : 'A film rather than a show.',
            $maxRuntime && $title->runtime > $maxRuntime => "Longer than you asked for, at {$title->length()}.",
            $this->shared($title, $answers->feeling->genres()) !== null => null,
            default => $this->outsideTheMood($title, $answers),
        };
    }

    private function outsideTheMood(Title $title, MoodAnswers $answers): string
    {
        $genre = $this->shared($title, $answers->company->favourites());

        return $genre
            ? "{$genre}, picked for watching {$answers->company->phrase()}."
            : 'From the popular list, outside your choices.';
    }

    private function match(Title $title, MoodAnswers $answers, int $position): string
    {
        $genre = $this->shared($title, $answers->feeling->genres());
        $reasons = array_values(array_filter([
            $this->spareTime($title, $answers, $genre),
            $this->cast($title, $genre),
            $this->secondGenre($title, $genre),
        ]));

        return $reasons ? $reasons[$position % count($reasons)] : "Listed under {$this->lower($genre)}.";
    }

    private function spareTime(Title $title, MoodAnswers $answers, string $genre): ?string
    {
        if ($answers->time !== Time::Short || ! $title->runtime) {
            return null;
        }

        $minutes = self::TWO_HOURS - $title->runtime;

        return "{$genre} that ends {$minutes} ".Str::plural('minute', $minutes).' before your two hours are up.';
    }

    private function cast(Title $title, string $genre): ?string
    {
        $names = collect($title->cast)->take(2)->map(fn (CastMember $member): string => $member->name);

        return $names->isEmpty() ? null : "{$genre} with {$names->join(' and ')}.";
    }

    private function secondGenre(Title $title, string $genre): ?string
    {
        $second = Arr::first($title->genres, fn (string $name): bool => $name !== $genre);

        return $second ? "Both {$this->lower($genre)} and {$this->lower($second)}." : null;
    }

    private function shared(Title $title, array $genres): ?string
    {
        $shared = Arr::first($genres, fn (int $genre): bool => isset($title->genres[$genre]));

        return $shared ? $title->genres[$shared] : null;
    }

    private function lower(string $genre): string
    {
        return mb_strtolower($genre);
    }
}
