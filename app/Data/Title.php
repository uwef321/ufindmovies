<?php

namespace App\Data;

final readonly class Title
{
    public function __construct(
        public int $id,
        public string $name,
        public string $overview,
        public string $tagline = '',
        public ?int $year = null,
        public ?int $runtime = null,
        public float $rating = 0,
        public array $genres = [],
        public ?string $poster = null,
        public ?string $backdrop = null,
        public ?string $trailer = null,
        public array $cast = [],
        public string $type = 'movie',
        public array $images = [],
    ) {}

    public function match(): int
    {
        return (int) round($this->rating * 10);
    }

    public function length(): string
    {
        if (! $this->runtime) {
            return '';
        }

        return intdiv($this->runtime, 60).'h '.($this->runtime % 60).'m';
    }

    public function url(): string
    {
        return route('titles.show', ['type' => $this->type, 'id' => $this->id]);
    }
}
