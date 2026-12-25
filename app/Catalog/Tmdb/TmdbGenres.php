<?php

namespace App\Catalog\Tmdb;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

class TmdbGenres
{
    private const SHOW_TO_SHARED = [
        10759 => [28, 12],
        10765 => [878, 14],
        10768 => [10752],
    ];

    private const CLOSEST_SHOW_GENRES = [
        28 => '10759',
        12 => '10759',
        878 => '10765',
        14 => '10765',
        10752 => '10768',
        36 => '10768',
        27 => '9648',
        53 => '80|9648',
        10749 => '10766|18',
    ];

    private ?Collection $names = null;

    public function __construct(private readonly TmdbClient $client) {}

    public function all(): Collection
    {
        return $this->names ??= collect(File::json(resource_path('data/genres.json')))
            ->union($this->names('movie'))
            ->union($this->names('tv')->except(array_keys(self::SHOW_TO_SHARED)))
            ->sort();
    }

    public function named(array $ids): array
    {
        $shared = collect($ids)->flatMap(fn (int $id): array => self::SHOW_TO_SHARED[$id] ?? [$id]);

        return $shared
            ->unique()
            ->mapWithKeys(fn (int $id): array => [$id => $this->all()->get($id)])
            ->filter()
            ->all();
    }

    public function query(string $type, int $genre): string
    {
        return $type === 'tv'
            ? self::CLOSEST_SHOW_GENRES[$genre] ?? (string) $genre
            : (string) $genre;
    }

    private function names(string $type): Collection
    {
        return collect($this->client->get("genre/{$type}/list")['genres'] ?? [])->pluck('name', 'id');
    }
}
