<?php

namespace App\Catalog\Artwork;

use App\Data\Title;

final readonly class PosterDesign
{
    private const MOTIFS = [
        28 => ['action', 'city'],
        12 => ['adventure', 'balloon'],
        16 => ['animation', 'balloon'],
        35 => ['comedy', 'disguise'],
        80 => ['crime', 'city', 'keyhole'],
        18 => ['drama', 'stage'],
        14 => ['fantasy'],
        27 => ['horror'],
        9648 => ['mystery', 'keyhole'],
        10749 => ['romance', 'tides'],
        878 => ['space', 'rocket'],
        53 => ['thriller', 'stairs'],
    ];

    private const BRIGHT = ['signal', 'sky', 'field', 'lemon', 'lagoon'];

    private const DARK = ['night', 'alarm', 'signal', 'field', 'lagoon'];

    private const DARK_MOTIFS = ['city', 'fantasy', 'horror', 'keyhole', 'mystery', 'rocket', 'space', 'stairs', 'thriller'];

    private const LETTER_WIDTH = 0.62;

    private const LINE_WIDTHS = ['crown' => 84, 'footing' => 84, 'slab' => 84, 'label' => 72];

    private function __construct(
        public Dice $dice,
        public string $motif,
        public string $palette,
        public string $layout,
        public float $letterSize,
    ) {}

    public static function for(Title $title): self
    {
        $dice = new Dice("{$title->type}:{$title->id}");
        $motifs = array_merge(...array_values(array_intersect_key(self::MOTIFS, $title->genres))) ?: ['reel'];
        $motif = $dice->pick('motif', $motifs);
        $layout = $dice->pick('layout', array_keys(self::LINE_WIDTHS));
        $palettes = in_array($motif, self::DARK_MOTIFS, true) ? self::DARK : self::BRIGHT;

        return new self(
            dice: $dice,
            motif: $motif,
            palette: $dice->pick('palette', $palettes),
            layout: $layout,
            letterSize: self::letterSize($title->name, self::LINE_WIDTHS[$layout]),
        );
    }

    private static function letterSize(string $name, int $lineWidth): float
    {
        $longestWord = max(array_map(mb_strlen(...), explode(' ', $name)));
        $ideal = match (true) {
            mb_strlen($name) <= 14 => 19,
            mb_strlen($name) <= 24 => 15.5,
            mb_strlen($name) <= 40 => 12,
            default => 9,
        };

        return round(max(5, min($ideal, $lineWidth / ($longestWord * self::LETTER_WIDTH))), 1);
    }
}
