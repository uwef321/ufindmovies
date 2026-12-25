<?php

namespace App\Catalog;

use App\Catalog\Tmdb\TmdbClient;
use App\Catalog\Tmdb\TmdbDiscoverQuery;
use App\Catalog\Tmdb\TmdbGenres;
use App\Catalog\Tmdb\TmdbMapper;
use App\Data\Filters;
use App\Data\Person;
use App\Data\Title;
use Illuminate\Support\Collection;

class TmdbCatalog implements Catalog
{
    private const CREDIT_LIMIT = 40;

    public function __construct(
        private readonly TmdbClient $client,
        private readonly TmdbMapper $mapper,
        private readonly TmdbGenres $genres,
        private readonly TmdbDiscoverQuery $discoverQuery,
    ) {}

    public function popular(): Collection
    {
        return $this->mapper->titles($this->results('trending/all/week'));
    }

    public function nowPlaying(): Collection
    {
        return $this->mapper->titles($this->results('movie/now_playing'), 'movie');
    }

    public function genres(): Collection
    {
        return $this->genres->all();
    }

    public function discover(Filters $filters): Collection
    {
        $results = $this->results("discover/{$filters->type}", $this->discoverQuery->build($filters));

        return $this->mapper->titles($results, $filters->type);
    }

    public function search(string $term): Collection
    {
        $term = trim($term);

        return $term === ''
            ? collect()
            : $this->mapper->titles($this->results('search/multi', ['query' => $term, 'include_adult' => 'false']));
    }

    public function find(string $type, int $id): ?Title
    {
        $credits = $type === 'tv' ? 'aggregate_credits' : 'credits';
        $row = $this->client->get("{$type}/{$id}", [
            'append_to_response' => "{$credits},videos,images",
            'include_image_language' => 'en,null',
        ]);

        return isset($row['id']) ? $this->mapper->title($row, $type) : null;
    }

    public function similar(string $type, int $id): Collection
    {
        return $this->mapper->titles($this->results("{$type}/{$id}/recommendations"), $type);
    }

    public function people(): Collection
    {
        return $this->mapper->people($this->results('person/popular'));
    }

    public function person(int $id): ?Person
    {
        $row = $this->client->get("person/{$id}", ['append_to_response' => 'combined_credits']);

        return isset($row['id']) ? $this->mapper->person($row, $this->credits($row)) : null;
    }

    private function credits(array $row): Collection
    {
        $rows = collect($row['combined_credits']['cast'] ?? [])->sortByDesc('vote_count')->all();

        return $this->mapper->titles($rows)->take(self::CREDIT_LIMIT);
    }

    private function results(string $path, array $query = []): array
    {
        return $this->client->get($path, $query)['results'] ?? [];
    }
}
