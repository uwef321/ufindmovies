<?php

namespace App\Data;

use Illuminate\Support\Collection;

final readonly class Person
{
    public function __construct(
        public int $id,
        public string $name,
        public string $biography = '',
        public ?string $photo = null,
        public ?string $birthday = null,
        public ?string $birthplace = null,
        public Collection $credits = new Collection,
    ) {}

    public function url(): string
    {
        return route('people.show', $this->id);
    }
}
