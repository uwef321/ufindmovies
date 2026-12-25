<?php

namespace App\Catalog;

use App\Data\CastMember;
use App\Data\Filters;
use App\Data\Person;
use App\Data\Title;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

class DemoCatalog implements Catalog
{
    private const PER_PAGE = 20;

    private ?Collection $titles = null;

    private ?Collection $profiles = null;

    private ?Collection $genres = null;

    public function popular(): Collection
    {
        return $this->titles()->sortByDesc('rating')->take(10)->values();
    }

    public function nowPlaying(): Collection
    {
        return $this->titles()->where('type', 'movie')->sortByDesc('year')->take(10)->values();
    }

    public function discover(Filters $filters): Collection
    {
        $sort = ['popular' => 'id', 'rating' => 'rating', 'newest' => 'year'][$filters->sort] ?? 'id';

        return $this->titles()
            ->where('type', $filters->type)
            ->when($filters->genre, fn (Collection $titles, int $genre) => $titles->filter(fn (Title $title): bool => isset($title->genres[$genre])))
            ->when($filters->yearFrom, fn (Collection $titles, int $year) => $titles->where('year', '>=', $year))
            ->when($filters->yearTo, fn (Collection $titles, int $year) => $titles->where('year', '<=', $year))
            ->when($filters->minRating, fn (Collection $titles, float $rating) => $titles->where('rating', '>=', $rating))
            ->when($filters->maxRuntime, fn (Collection $titles, int $runtime) => $titles->where('runtime', '<=', $runtime))
            ->sortByDesc($sort)
            ->forPage($filters->page, self::PER_PAGE)
            ->values();
    }

    public function search(string $term): Collection
    {
        $term = mb_strtolower(trim($term));

        return $term === ''
            ? collect()
            : $this->titles()
                ->filter(fn (Title $title): bool => str_contains(mb_strtolower($title->name), $term))
                ->values();
    }

    public function find(string $type, int $id): ?Title
    {
        return $this->titles()->where('type', $type)->firstWhere('id', $id);
    }

    public function similar(string $type, int $id): Collection
    {
        $genres = $this->find($type, $id)?->genres ?? [];

        return $this->titles()
            ->filter(fn (Title $title): bool => $title->id !== $id && array_intersect_key($title->genres, $genres) !== [])
            ->sortByDesc(fn (Title $title): int => count(array_intersect_key($title->genres, $genres)))
            ->take(10)
            ->values();
    }

    public function people(): Collection
    {
        return $this->profiles()->map(fn (array $profile): Person => $this->profile($profile))->values();
    }

    public function person(int $id): ?Person
    {
        $profile = $this->profiles()->get($id);

        return $profile ? $this->profile($profile) : null;
    }

    public function genres(): Collection
    {
        return $this->genres ??= collect(File::json(resource_path('data/genres.json')));
    }

    private function titles(): Collection
    {
        return $this->titles ??= collect(File::json(resource_path('data/titles.json')))
            ->map(fn (array $row): Title => $this->title($row));
    }

    private function profiles(): Collection
    {
        return $this->profiles ??= collect(File::json(resource_path('data/people.json')))->keyBy('id');
    }

    private function title(array $row): Title
    {
        return new Title(
            id: $row['id'],
            name: $row['title'],
            overview: $row['overview'],
            tagline: $row['tagline'],
            year: $row['year'],
            runtime: $row['runtime'],
            rating: $row['rating'],
            genres: $this->genres()->only($row['genres'])->all(),
            cast: array_map($this->castMember(...), $row['cast']),
            type: $row['type'],
        );
    }

    private function castMember(array $role): CastMember
    {
        return new CastMember($role['person'], $this->profiles()[$role['person']]['name'], $role['character']);
    }

    private function profile(array $row): Person
    {
        return new Person(
            id: $row['id'],
            name: $row['name'],
            biography: $row['biography'],
            birthday: $row['birthday'],
            birthplace: $row['birthplace'],
            credits: $this->credits($row['id']),
        );
    }

    private function credits(int $id): Collection
    {
        return $this->titles()
            ->filter(fn (Title $title): bool => in_array($id, array_column($title->cast, 'id'), true))
            ->sortByDesc('year')
            ->values();
    }
}
