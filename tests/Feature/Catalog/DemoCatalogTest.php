<?php

namespace Tests\Feature\Catalog;

use App\Catalog\DemoCatalog;
use App\Data\Filters;
use App\Data\Person;
use App\Data\Title;
use Illuminate\Support\Collection;
use Tests\TestCase;

class DemoCatalogTest extends TestCase
{
    private DemoCatalog $catalog;

    protected function setUp(): void
    {
        parent::setUp();

        $this->catalog = new DemoCatalog;
    }

    public function test_every_genre_has_at_least_three_titles(): void
    {
        $titles = $this->allTitles();

        foreach ($this->catalog->genres() as $id => $name) {
            $count = $titles->filter(fn (Title $title): bool => isset($title->genres[$id]))->count();

            $this->assertGreaterThanOrEqual(3, $count, $name);
        }
    }

    public function test_movies_and_shows_each_fill_a_page(): void
    {
        $this->assertCount(20, $this->catalog->discover(new Filters('movie')));
        $this->assertCount(20, $this->catalog->discover(new Filters('tv')));
    }

    public function test_every_title_is_complete(): void
    {
        foreach ($this->allTitles() as $title) {
            $this->assertNotSame('', $title->overview);
            $this->assertNotSame('', $title->tagline);
            $this->assertNotEmpty($title->genres);
            $this->assertGreaterThanOrEqual(5, count($title->cast));
        }
    }

    public function test_every_person_has_a_profile_and_credits(): void
    {
        $this->assertCount(16, $this->catalog->people());

        $this->catalog->people()->each(function (Person $person): void {
            $this->assertNotSame('', $person->biography);
            $this->assertNotNull($person->birthday);
            $this->assertNotNull($person->birthplace);
            $this->assertTrue($person->credits->isNotEmpty());
        });
    }

    public function test_filters_narrow_the_listing(): void
    {
        $titles = $this->catalog->discover(new Filters('tv', genre: 27, yearFrom: 2020, minRating: 7.5, maxRuntime: 60));

        $this->assertSame(['The Night Ferry'], $titles->pluck('name')->all());
    }

    public function test_an_empty_search_finds_nothing(): void
    {
        $this->assertTrue($this->catalog->search(' ')->isEmpty());
        $this->assertSame('Salt Circuit', $this->catalog->search('salt CIR')->first()->name);
    }

    public function test_unknown_records_are_null(): void
    {
        $this->assertNull($this->catalog->find('tv', 100001));
        $this->assertNull($this->catalog->person(1));
    }

    private function allTitles(): Collection
    {
        return collect(['movie', 'tv'])->crossJoin([1, 2])
            ->flatMap(fn (array $pair) => $this->catalog->discover(new Filters($pair[0], page: $pair[1])));
    }
}
