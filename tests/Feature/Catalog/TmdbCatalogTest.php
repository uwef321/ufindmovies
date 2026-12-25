<?php

namespace Tests\Feature\Catalog;

use App\Catalog\Catalog;
use App\Catalog\DemoCatalog;
use App\Catalog\TmdbCatalog;
use App\Data\Filters;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TmdbCatalogTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.tmdb.token' => 'test-token',
            'services.tmdb.url' => 'https://tmdb.test/3',
            'services.tmdb.images' => 'https://images.test',
        ]);
        Http::preventStrayRequests();
    }

    public function test_the_token_decides_which_catalog_is_bound(): void
    {
        $this->assertInstanceOf(TmdbCatalog::class, $this->catalog());

        config(['services.tmdb.token' => null]);

        $this->assertInstanceOf(DemoCatalog::class, $this->catalog());
    }

    public function test_it_maps_a_movie(): void
    {
        $this->fake(['movie/7*' => [
            'id' => 7,
            'title' => 'Night Train',
            'overview' => 'A train.',
            'tagline' => 'All aboard.',
            'release_date' => '2019-04-02',
            'runtime' => 101,
            'vote_average' => 7.25,
            'genres' => [['id' => 53, 'name' => 'Thriller']],
            'poster_path' => '/poster.jpg',
            'backdrop_path' => '/backdrop.jpg',
            'credits' => ['cast' => [['id' => 3, 'name' => 'Ana Bell', 'character' => 'Guard', 'profile_path' => null]]],
            'videos' => ['results' => [
                ['site' => 'YouTube', 'type' => 'Teaser', 'key' => 'teaser', 'official' => true],
                ['site' => 'Vimeo', 'type' => 'Trailer', 'key' => 'vimeo', 'official' => true],
                ['site' => 'YouTube', 'type' => 'Trailer', 'key' => 'fan', 'official' => false],
                ['site' => 'YouTube', 'type' => 'Trailer', 'key' => 'official', 'official' => true],
            ]],
            'images' => ['backdrops' => [['file_path' => '/one.jpg'], ['file_path' => null]]],
        ]]);

        $title = $this->catalog()->find('movie', 7);

        $this->assertSame('Night Train', $title->name);
        $this->assertSame(2019, $title->year);
        $this->assertSame(101, $title->runtime);
        $this->assertSame([53 => 'Thriller'], $title->genres);
        $this->assertSame('https://images.test/w500/poster.jpg', $title->poster);
        $this->assertSame('official', $title->trailer);
        $this->assertSame('Guard', $title->cast[0]->character);
        $this->assertNull($title->cast[0]->photo);
        $this->assertSame(['https://images.test/w1280/one.jpg'], $title->images);
        Http::assertSent(fn (Request $request): bool => $request->hasHeader('Authorization', 'Bearer test-token'));
    }

    public function test_it_maps_a_show_with_shared_genres(): void
    {
        $this->fake(['tv/8*' => [
            'id' => 8,
            'name' => 'Far Station',
            'first_air_date' => '2021-01-01',
            'episode_run_time' => [],
            'last_episode_to_air' => ['runtime' => 48],
            'genres' => [['id' => 10765, 'name' => 'Sci-Fi & Fantasy'], ['id' => 18, 'name' => 'Drama']],
            'aggregate_credits' => ['cast' => [['id' => 4, 'name' => 'Leo Marsh', 'roles' => [['character' => 'Pilot']]]]],
        ]]);

        $title = $this->catalog()->find('tv', 8);

        $this->assertSame('Far Station', $title->name);
        $this->assertSame('tv', $title->type);
        $this->assertSame(48, $title->runtime);
        $this->assertEqualsCanonicalizing([878, 14, 18], array_keys($title->genres));
        $this->assertSame('Pilot', $title->cast[0]->character);
    }

    public function test_missing_values_are_safe(): void
    {
        $this->fake(['movie/9*' => [
            'id' => 9,
            'title' => 'Bare',
            'overview' => null,
            'tagline' => null,
            'release_date' => '',
            'runtime' => 0,
            'vote_average' => null,
            'genres' => null,
            'poster_path' => null,
            'credits' => null,
            'videos' => null,
            'images' => null,
        ]]);

        $title = $this->catalog()->find('movie', 9);

        $this->assertSame('', $title->overview);
        $this->assertNull($title->year);
        $this->assertNull($title->runtime);
        $this->assertNull($title->poster);
        $this->assertSame(0.0, $title->rating);
        $this->assertSame([], $title->cast);
    }

    public function test_discover_sends_movie_filters(): void
    {
        $this->fake(['discover/movie*' => ['results' => [['id' => 1, 'title' => 'One']]]]);

        $titles = $this->catalog()->discover(new Filters('movie', 878, 1990, 1999, 7.0, 120, 'rating', 2));

        $this->assertSame(['One'], $titles->pluck('name')->all());
        $this->assertQuery([
            'with_genres' => '878',
            'primary_release_date.gte' => '1990-01-01',
            'primary_release_date.lte' => '1999-12-31',
            'vote_average.gte' => '7',
            'with_runtime.lte' => '120',
            'sort_by' => 'vote_average.desc',
            'page' => '2',
        ]);
    }

    public function test_discover_translates_genres_and_dates_for_shows(): void
    {
        $this->travelTo('2026-05-10');
        $this->fake(['discover/tv*' => ['results' => [['id' => 2, 'name' => 'Two']]]]);

        $titles = $this->catalog()->discover(new Filters('tv', 878, sort: 'newest'));

        $this->assertSame('tv', $titles->first()->type);
        $this->assertQuery([
            'with_genres' => '10765',
            'first_air_date.lte' => '2026-05-10',
            'sort_by' => 'first_air_date.desc',
        ]);
    }

    public function test_search_keeps_only_movies_and_shows(): void
    {
        $this->fake(['search/multi*' => ['results' => [
            ['id' => 1, 'media_type' => 'movie', 'title' => 'Film'],
            ['id' => 2, 'media_type' => 'person', 'name' => 'Someone'],
            ['id' => 3, 'media_type' => 'tv', 'name' => 'Series'],
        ]]]);

        $this->assertSame(['Film', 'Series'], $this->catalog()->search('  s ')->pluck('name')->all());
        $this->assertTrue($this->catalog()->search('  ')->isEmpty());
    }

    public function test_it_maps_a_person_with_distinct_credits(): void
    {
        $this->fake(['person/5*' => [
            'id' => 5,
            'name' => 'Ana Bell',
            'biography' => null,
            'birthday' => null,
            'place_of_birth' => 'Lisbon, Portugal',
            'profile_path' => '/ana.jpg',
            'combined_credits' => ['cast' => [
                ['id' => 1, 'media_type' => 'movie', 'title' => 'Small', 'vote_count' => 3],
                ['id' => 2, 'media_type' => 'tv', 'name' => 'Large', 'vote_count' => 90],
                ['id' => 2, 'media_type' => 'tv', 'name' => 'Large', 'vote_count' => 90],
            ]],
        ]]);

        $person = $this->catalog()->person(5);

        $this->assertSame('', $person->biography);
        $this->assertSame('Lisbon, Portugal', $person->birthplace);
        $this->assertSame('https://images.test/h632/ana.jpg', $person->photo);
        $this->assertSame(['Large', 'Small'], $person->credits->pluck('name')->all());
    }

    public function test_successful_responses_are_cached_as_arrays(): void
    {
        $this->fake(['person/popular*' => ['results' => [['id' => 5, 'name' => 'Ana Bell']]]]);

        $this->catalog()->people();
        $this->app->forgetScopedInstances();
        $people = $this->catalog()->people();

        $this->assertSame('Ana Bell', $people->first()->name);
        Http::assertSentCount(1);
    }

    public function test_failures_are_empty_and_not_cached(): void
    {
        Http::fake(['*/movie/now_playing*' => Http::sequence()
            ->push(['status_message' => 'Down'], 500)
            ->push(['results' => [['id' => 1, 'title' => 'Back']]]),
            '*' => Http::response(['genres' => []])]);

        $this->assertTrue($this->catalog()->nowPlaying()->isEmpty());
        $this->assertSame('Back', $this->catalog()->nowPlaying()->first()->name);
    }

    public function test_missing_records_are_null(): void
    {
        Http::fake(['*' => Http::response(['status_code' => 34], 404)]);

        $this->assertNull($this->catalog()->find('movie', 404));
        $this->assertNull($this->catalog()->person(404));
        $this->assertTrue($this->catalog()->similar('tv', 404)->isEmpty());
    }

    public function test_an_unreachable_service_is_tried_once_and_keeps_default_genres(): void
    {
        $attempts = 0;
        Http::fake(function (Request $request) use (&$attempts) {
            $attempts++;

            return Http::failedConnection()($request);
        });

        $this->assertTrue($this->catalog()->popular()->isEmpty());
        $this->assertSame('Drama', $this->catalog()->genres()->get(18));
        $this->assertSame(1, $attempts);
    }

    private function catalog(): Catalog
    {
        $this->app->forgetInstance(Catalog::class);

        return $this->app->make(Catalog::class);
    }

    private function fake(array $responses): void
    {
        Cache::flush();
        Http::fake([
            ...collect($responses)->mapWithKeys(fn (array $body, string $path): array => ["https://tmdb.test/3/{$path}" => Http::response($body)]),
            'https://tmdb.test/3/genre/*' => Http::response(['genres' => []]),
        ]);
    }

    private function assertQuery(array $expected): void
    {
        Http::assertSent(function (Request $request) use ($expected): bool {
            foreach ($expected as $key => $value) {
                if (! str_contains($request->url(), http_build_query([$key => $value]))) {
                    return false;
                }
            }

            return true;
        });
    }
}
