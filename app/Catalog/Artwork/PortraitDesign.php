<?php

namespace App\Catalog\Artwork;

use App\Data\Person;

final readonly class PortraitDesign
{
    private const INKS = ['pink', 'red', 'blue', 'yellow'];

    private const HAIR = ['crop', 'bob', 'bun', 'long', 'curls', 'swept', 'brim', 'beret'];

    private const COLLARS = ['shirt', 'roll', 'lapel', 'scarf'];

    private function __construct(
        public Dice $dice,
        public string $ink,
        public string $hair,
        public string $collar,
        public bool $reversed,
        public bool $mirrored,
        public bool $glasses,
    ) {}

    public static function for(Person $person): self
    {
        $dice = new Dice("person:{$person->id}");

        return new self(
            dice: $dice,
            ink: $dice->pick('ink', self::INKS),
            hair: $dice->pick('hair', self::HAIR),
            collar: $dice->pick('collar', self::COLLARS),
            reversed: $dice->pick('reversed', [true, false]),
            mirrored: $dice->pick('mirrored', [true, false]),
            glasses: $dice->between('glasses', 1, 4) === 1,
        );
    }

    public function profile(): string
    {
        $brow = $this->dice->between('brow', -2, 2);
        $nose = $this->dice->between('nose', -3, 5);
        $bridge = $this->dice->between('bridge', -2, 3);
        $lips = $this->dice->between('lips', -1, 3);
        $chin = $this->dice->between('chin', -4, 4);

        return implode(' ', [
            'M96 44C124 42 142 60 144 82',
            'C145 90', 147 + $brow, 94, 146 + $brow, 99,
            'C146 104', 144 + $bridge, 106, 146 + $bridge, 110,
            'C150 117', 157 + $nose, 125, 160 + $nose, 130,
            'C161 135 154 137 149 138',
            'C148 141', 151 + $lips, 143, 152 + $lips, 146,
            'C152 149 148 150 146 151',
            'C150 152', 151 + $lips, 155, 150 + $lips, 158,
            'C148 161 145 161 145 164',
            'C147 168', 148 + $chin, 172, 146 + $chin, 177,
            'C143 185 134 188 124 186',
            'C117 185 112 184 110 188',
            'C108 200 112 212 120 222',
            'L132 262H34L52 216',
            'C60 204 60 190 56 176',
            'C44 160 38 140 38 112',
            'C38 72 62 45 96 44Z',
        ]);
    }
}
