<?php

namespace App\View\Components\Title;

use App\Data\Title;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class Heading extends Component
{
    private const COMFORTABLE_LINE = 8.5;

    private const SPACE = 0.14;

    public function __construct(public Title $title) {}

    public function lineWidth(): float
    {
        $words = collect(preg_split('/\s+/u', trim($this->title->name)))->map($this->wordWidth(...));
        $lines = (int) ceil($this->join($words) / self::COMFORTABLE_LINE);

        return $words->keys()
            ->flatMap(fn (int $start): Collection => $words->keys()->slice($start)
                ->map(fn (int $end): float => $this->join($words->slice($start, $end - $start + 1))))
            ->sort()
            ->first(fn (float $width): bool => $this->countLines($words, $width) <= $lines);
    }

    public function render(): View
    {
        return view('components.title.heading');
    }

    private function countLines(Collection $words, float $limit): int
    {
        $lines = 1;
        $used = 0.0;

        foreach ($words as $width) {
            if ($width > $limit) {
                return PHP_INT_MAX;
            }

            $next = $used > 0 ? $used + self::SPACE + $width : $width;
            $fits = $next <= $limit + 0.001;
            $lines += $fits ? 0 : 1;
            $used = $fits ? $next : $width;
        }

        return $lines;
    }

    private function join(Collection $words): float
    {
        return $words->sum() + self::SPACE * ($words->count() - 1);
    }

    private function wordWidth(string $word): float
    {
        return collect(mb_str_split($word))->sum(fn (string $letter): float => match (true) {
            str_contains('ijl.,:;\'’!|', $letter) => 0.27,
            str_contains('frtI1-()', $letter) => 0.41,
            str_contains('mwMW', $letter) => 0.92,
            preg_match('/\p{Lu}/u', $letter) === 1 => 0.70,
            preg_match('/\p{Han}|\p{Hiragana}|\p{Katakana}|\p{Hangul}/u', $letter) === 1 => 1.0,
            default => 0.57,
        });
    }
}
