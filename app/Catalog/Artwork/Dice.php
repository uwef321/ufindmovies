<?php

namespace App\Catalog\Artwork;

final readonly class Dice
{
    public function __construct(private string $seed) {}

    public function between(string $roll, int $lowest, int $highest): int
    {
        return $lowest + $this->roll($roll) % ($highest - $lowest + 1);
    }

    public function pick(string $roll, array $options): mixed
    {
        return $options[$this->roll($roll) % count($options)];
    }

    private function roll(string $roll): int
    {
        return hexdec(hash('xxh32', "{$this->seed}:{$roll}"));
    }
}
