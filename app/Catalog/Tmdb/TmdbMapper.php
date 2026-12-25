<?php

namespace App\Catalog\Tmdb;

use App\Data\CastMember;
use App\Data\Person;
use App\Data\Title;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class TmdbMapper
{
    private const CAST_LIMIT = 18;

    private const IMAGE_LIMIT = 8;

    public function __construct(private readonly TmdbGenres $genres) {}

    public function titles(?array $rows, ?string $type = null): Collection
    {
        return collect($rows)
            ->filter(fn (array $row): bool => isset($row['id']) && in_array($type ?? $row['media_type'] ?? null, ['movie', 'tv'], true))
            ->map(fn (array $row): Title => $this->title($row, $type ?? $row['media_type']))
            ->unique(fn (Title $title): string => $title->type.':'.$title->id)
            ->values();
    }

    public function title(array $row, string $type): Title
    {
        return new Title(
            id: $row['id'],
            name: $row['title'] ?? $row['name'] ?? $row['original_title'] ?? $row['original_name'] ?? 'Untitled',
            overview: $row['overview'] ?? '',
            tagline: $row['tagline'] ?? '',
            year: $this->year($row['release_date'] ?? $row['first_air_date'] ?? null),
            runtime: $this->runtime($row),
            rating: (float) ($row['vote_average'] ?? 0),
            genres: $this->genres->named($row['genre_ids'] ?? array_column($row['genres'] ?? [], 'id')),
            poster: $this->image($row['poster_path'] ?? null, 'w500'),
            backdrop: $this->image($row['backdrop_path'] ?? null, 'w1280'),
            trailer: $this->trailer($row['videos']['results'] ?? []),
            cast: $this->cast($row['aggregate_credits']['cast'] ?? $row['credits']['cast'] ?? []),
            type: $type,
            images: $this->images($row['images']['backdrops'] ?? []),
        );
    }

    public function people(?array $rows): Collection
    {
        return collect($rows)
            ->filter(fn (array $row): bool => isset($row['id'], $row['name']))
            ->map(fn (array $row): Person => $this->person($row, $this->titles($row['known_for'] ?? [])))
            ->unique('id')
            ->values();
    }

    public function person(array $row, Collection $credits): Person
    {
        return new Person(
            id: $row['id'],
            name: $row['name'] ?? 'Unknown',
            biography: $row['biography'] ?? '',
            photo: $this->image($row['profile_path'] ?? null, 'h632'),
            birthday: ($row['birthday'] ?? null) ?: null,
            birthplace: ($row['place_of_birth'] ?? null) ?: null,
            credits: $credits,
        );
    }

    private function cast(array $rows): array
    {
        return collect($rows)
            ->filter(fn (array $row): bool => isset($row['id'], $row['name']))
            ->unique('id')
            ->take(self::CAST_LIMIT)
            ->map(fn (array $row): CastMember => new CastMember(
                id: $row['id'],
                name: $row['name'],
                character: $row['character'] ?? $row['roles'][0]['character'] ?? '',
                photo: $this->image($row['profile_path'] ?? null, 'h632'),
            ))
            ->values()
            ->all();
    }

    private function trailer(array $videos): ?string
    {
        return collect($videos)
            ->where('site', 'YouTube')
            ->whereIn('type', ['Trailer', 'Teaser'])
            ->sortByDesc(fn (array $video): array => [$video['type'] === 'Trailer', $video['official'] ?? false])
            ->value('key');
    }

    private function images(array $rows): array
    {
        return collect($rows)
            ->pluck('file_path')
            ->filter()
            ->take(self::IMAGE_LIMIT)
            ->map(fn (string $path): ?string => $this->image($path, 'w1280'))
            ->values()
            ->all();
    }

    private function runtime(array $row): ?int
    {
        $minutes = $row['runtime']
            ?? $row['episode_run_time'][0]
            ?? $row['last_episode_to_air']['runtime']
            ?? null;

        return $minutes ?: null;
    }

    private function year(?string $date): ?int
    {
        return (int) Str::before($date ?? '', '-') ?: null;
    }

    private function image(?string $path, string $size): ?string
    {
        return $path ? config('services.tmdb.images')."/{$size}{$path}" : null;
    }
}
