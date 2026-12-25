<?php

namespace App\Moods;

use App\Data\Title;

final readonly class Pick
{
    public function __construct(
        public Title $title,
        public string $reason,
        public bool $exact,
    ) {}
}
