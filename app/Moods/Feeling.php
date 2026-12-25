<?php

namespace App\Moods;

enum Feeling: string
{
    case Funny = 'funny';
    case Comforting = 'comforting';
    case Exciting = 'exciting';
    case Puzzling = 'puzzling';
    case Moving = 'moving';
    case Frightening = 'frightening';

    public function phrase(): string
    {
        return $this->value;
    }

    public function genres(): array
    {
        return match ($this) {
            self::Funny => [35],
            self::Comforting => [16, 14, 10749],
            self::Exciting => [28, 12, 878],
            self::Puzzling => [9648, 80],
            self::Moving => [18, 10749],
            self::Frightening => [27, 53],
        };
    }
}
