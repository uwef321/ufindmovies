<?php

namespace App\Moods;

enum Company: string
{
    case Alone = 'alone';
    case Couple = 'couple';
    case Friends = 'friends';
    case Children = 'children';

    public function phrase(): string
    {
        return match ($this) {
            self::Alone => 'on my own',
            self::Couple => 'as a couple',
            self::Friends => 'with friends',
            self::Children => 'with children',
        };
    }

    public function favourites(): array
    {
        return match ($this) {
            self::Alone => [18, 9648],
            self::Couple => [10749, 18],
            self::Friends => [35, 28, 27],
            self::Children => [16, 12, 14],
        };
    }

    public function avoids(): array
    {
        return $this === self::Children ? [27, 53, 80] : [];
    }
}
