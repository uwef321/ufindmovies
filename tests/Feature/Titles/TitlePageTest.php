<?php

namespace Tests\Feature\Titles;

use App\Catalog\Catalog;
use App\Data\CastMember;
use App\Data\Title;
use Illuminate\Testing\TestResponse;
use Mockery\MockInterface;
use Tests\TestCase;

class TitlePageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_movie_page_shows_the_programme_entry(): void
    {
        $this->showTitle([
            'tagline' => 'Keep the light on.',
            'year' => 2019,
            'runtime' => 95,
            'rating' => 7.25,
            'genres' => [18 => 'Drama', 53 => 'Thriller'],
        ])
            ->assertOk()
            ->assertSeeInOrder(['Harbour Lights', 'Rating out of 10', '7.3', '2019', '1h 35m', 'Drama, Thriller', 'Keep the light on.', 'A keeper returns to the coast.']);
    }

    public function test_show_without_a_length_leaves_the_length_out(): void
    {
        $this->showTitle(['type' => 'tv', 'year' => 2022])
            ->assertOk()
            ->assertSee('2022')
            ->assertDontSee('Length');
    }

    public function test_title_without_a_rating_says_so(): void
    {
        $this->showTitle()
            ->assertSee('Not rated yet')
            ->assertDontSee('out of 10');
    }

    public function test_cast_members_link_to_their_pages(): void
    {
        $this->showTitle(['cast' => [new CastMember(77, 'Ana Reyes', 'The Keeper')]])
            ->assertSee(route('people.show', 77))
            ->assertSeeInOrder(['Ana Reyes', 'The Keeper']);
    }

    public function test_similar_titles_link_to_their_pages(): void
    {
        $similar = new Title(id: 8, name: 'Low Tide', overview: '', type: 'tv');

        $this->showTitle(similar: [$similar])
            ->assertSee('Similar titles')
            ->assertSee($similar->url());
    }

    public function test_trailer_waits_until_it_is_opened(): void
    {
        $this->showTitle(['trailer' => 'abc123'])
            ->assertSee('Watch trailer')
            ->assertSee('data-trailer="abc123"', false)
            ->assertDontSee('<iframe', false);
    }

    public function test_gallery_shows_every_still(): void
    {
        $this->showTitle(['images' => ['/stills/one.jpg', '/stills/two.jpg']])
            ->assertSee('/stills/one.jpg')
            ->assertSee('/stills/two.jpg')
            ->assertSee('Next still');
    }

    public function test_single_still_has_no_step_buttons(): void
    {
        $this->showTitle(['images' => ['/stills/one.jpg']])
            ->assertSee('/stills/one.jpg')
            ->assertDontSee('Next still');
    }

    public function test_missing_details_leave_no_empty_sections(): void
    {
        $this->showTitle()
            ->assertOk()
            ->assertDontSee('Watch trailer')
            ->assertDontSee('Stills')
            ->assertDontSee('Cast')
            ->assertDontSee('Similar titles');
    }

    public function test_page_offers_saving_and_sharing(): void
    {
        $this->showTitle()
            ->assertSee('data-save="movie:7"', false)
            ->assertSee('data-share="'.route('titles.show', ['type' => 'movie', 'id' => 7]).'"', false);
    }

    public function test_unknown_titles_are_not_found(): void
    {
        $this->mock(Catalog::class, fn (MockInterface $catalog) => $catalog->shouldReceive('find')->with('movie', 404)->andReturnNull());

        $this->get('/movie/404')->assertNotFound();
        $this->get('/book/1')->assertNotFound();
    }

    private function showTitle(array $details = [], array $similar = []): TestResponse
    {
        $title = new Title(...[
            'id' => 7,
            'name' => 'Harbour Lights',
            'overview' => 'A keeper returns to the coast.',
            ...$details,
        ]);

        $this->mock(Catalog::class, function (MockInterface $catalog) use ($title, $similar): void {
            $catalog->shouldReceive('find')->with($title->type, $title->id)->andReturn($title);
            $catalog->shouldReceive('similar')->with($title->type, $title->id)->andReturn(collect($similar));
        });

        return $this->get($title->url());
    }
}
