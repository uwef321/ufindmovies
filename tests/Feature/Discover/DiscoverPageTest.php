<?php

namespace Tests\Feature\Discover;

use App\Data\Filters;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DiscoverPageTest extends TestCase
{
    use UsesFakeCatalog;

    public function test_it_passes_every_filter_to_the_catalog(): void
    {
        $catalog = $this->useCatalog(1);

        $this->get('/discover?type=tv&genre=18&year_from=1990&year_to=1999&min_rating=7.5&max_runtime=120&sort=rating&page=1')
            ->assertOk()
            ->assertSee('Drama shows');

        $this->assertEquals(new Filters('tv', 18, 1990, 1999, 7.5, 120, 'rating', 1), $catalog->requested);
    }

    public function test_blank_fields_fall_back_to_defaults(): void
    {
        $catalog = $this->useCatalog(1);

        $this->get('/discover?type=&genre=&year_from=&year_to=&min_rating=&max_runtime=&sort=')->assertOk();

        $this->assertEquals(new Filters, $catalog->requested);
    }

    #[DataProvider('invalidQueries')]
    public function test_it_rejects_invalid_filters(string $query, string $field): void
    {
        $this->useCatalog(1);

        $this->get("/discover?{$query}")
            ->assertRedirect()
            ->assertSessionHasErrors($field);
    }

    public function test_a_rejected_filter_is_dropped_and_the_others_stay(): void
    {
        $this->useCatalog(1);

        $this->get('/discover?genre=18&min_rating=11&sort=rating')
            ->assertRedirect(route('discover', ['genre' => 18, 'sort' => 'rating']));
    }

    public static function invalidQueries(): array
    {
        return [
            'unknown type' => ['type=book', 'type'],
            'unknown genre' => ['genre=999', 'genre'],
            'list instead of a genre' => ['genre[]=18', 'genre'],
            'year out of range' => ['year_from=1200', 'year_from'],
            'years in the wrong order' => ['year_from=2010&year_to=2000', 'year_to'],
            'rating out of range' => ['min_rating=11', 'min_rating'],
            'negative length' => ['max_runtime=-1', 'max_runtime'],
            'unknown sort' => ['sort=worst', 'sort'],
            'page zero' => ['page=0', 'page'],
        ];
    }

    public function test_it_shows_validation_errors(): void
    {
        $this->useCatalog(1);

        $this->followingRedirects()
            ->get('/discover?year_from=2010&year_to=2000')
            ->assertOk()
            ->assertSee('The last year must be the same as or after the first.');
    }

    public function test_each_active_filter_can_be_removed_on_its_own(): void
    {
        $this->useCatalog(1);

        $this->get('/discover?genre=18&min_rating=7&page=1')
            ->assertSee('href="'.e(route('discover', ['min_rating' => 7])).'"', false)
            ->assertSee('href="'.e(route('discover', ['genre' => 18])).'"', false)
            ->assertSee('Rated 7 and up');
    }

    public function test_page_links_keep_the_filters(): void
    {
        $this->useCatalog(1, pages: 3);

        $this->get('/discover?genre=18&page=2')
            ->assertSee(route('discover', ['genre' => 18, 'page' => 1]))
            ->assertSee(route('discover', ['genre' => 18, 'page' => 3]));
    }

    public function test_the_last_page_has_no_next_link(): void
    {
        $this->useCatalog(1, pages: 2);

        $this->get('/discover?page=2')
            ->assertSee('rel="prev"', false)
            ->assertDontSee('rel="next"', false);
    }

    public function test_it_offers_a_reset_when_nothing_matches(): void
    {
        $this->useCatalog();

        $this->get('/discover?type=tv&genre=35')
            ->assertOk()
            ->assertSee('No shows match these filters')
            ->assertSee('Reset filters');
    }

    public function test_it_points_back_from_a_page_past_the_end(): void
    {
        $this->useCatalog(1);

        $this->get('/discover?page=9')->assertOk()->assertSee('There is nothing on page 9');
    }
}
