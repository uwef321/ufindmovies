<?php

namespace App\Moods;

enum Time: string
{
    case Short = 'short';
    case Sitting = 'sitting';
    case Episodes = 'episodes';

    public function phrase(): string
    {
        return match ($this) {
            self::Short => 'under two hours',
            self::Sitting => 'one sitting',
            self::Episodes => 'episodes',
        };
    }

    public function type(): string
    {
        return $this === self::Episodes ? 'tv' : 'movie';
    }

    public function maxRuntime(): ?int
    {
        return $this === self::Short ? 119 : null;
    }
}
