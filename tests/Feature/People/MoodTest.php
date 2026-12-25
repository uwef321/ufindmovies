<?php

namespace Tests\Feature\People;

use App\Catalog\Catalog;
use App\Data\CastMember;
use App\Data\Filters;
use App\Data\Title;
use App\Moods\Company;
use App\Moods\Feeling;
use App\Moods\MoodAnswers;
use App\Moods\MoodFinder;
use App\Moods\Pick;
use App\Moods\ReasonWriter;
use App\Moods\Time;
use Illuminate\Support\Collection;
use Mockery\MockInterface;
use Tests\TestCase;

class MoodTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_the_form_offers_every_choice(): void
    {
        $response = $this->get(route('mood'))->assertOk()->assertDontSee('id="picks"', false);

        foreach ([...Feeling::cases(), ...Company::cases(), ...Time::cases()] as $choice) {
            $response->assertSee('value="'.$choice->value.'"', false)->assertSee($choice->phrase());
        }
    }

    public function test_every_combination_gives_three_different_picks(): void
    {
        $finder = $this->app->make(MoodFinder::class);

        foreach (Feeling::cases() as $feeling) {
            foreach (Company::cases() as $company) {
                foreach (Time::cases() as $time) {
                    $picks = $finder->picks(new MoodAnswers($feeling, $company, $time));

                    $this->assertCount(3, $picks->unique(fn (Pick $pick): string => $pick->title->url()));
                    $this->assertTrue($picks->every(fn (Pick $pick): bool => $pick->reason !== ''));
                }
            }
        }
    }

    public function test_answers_become_filters(): void
    {
        $filters = (new MoodAnswers(Feeling::Frightening, Company::Alone, Time::Short))->filters();

        $this->assertEquals([
            new Filters(type: 'movie', genre: 27, minRating: 6.5, maxRuntime: 119),
            new Filters(type: 'movie', genre: 53, minRating: 6.5, maxRuntime: 119),
        ], $filters);
        $this->assertSame('tv', (new MoodAnswers(Feeling::Comforting, Company::Alone, Time::Episodes))->filters()[0]->type);
    }

    public function test_a_result_can_be_shared_by_its_address(): void
    {
        $address = route('mood', ['feeling' => 'moving', 'company' => 'couple', 'time' => 'sitting']);

        $this->get($address)
            ->assertOk()
            ->assertSee('Three titles fit')
            ->assertSee('<option value="moving" selected', false)
            ->assertSee('<option value="couple" selected', false)
            ->assertSee('<option value="sitting" selected', false);
    }

    public function test_picks_for_children_never_include_frightening_titles(): void
    {
        $fright = new Title(1, 'Fright', '', genres: [27 => 'Horror', 16 => 'Animation'], rating: 9);
        $gentle = new Title(2, 'Gentle', '', genres: [16 => 'Animation'], rating: 7);
        $this->mockCatalog(collect([$fright, $gentle]), collect([$fright]));

        $picks = $this->app->make(MoodFinder::class)
            ->picks(new MoodAnswers(Feeling::Frightening, Company::Children, Time::Sitting));

        $this->assertSame(['Gentle'], $picks->pluck('title.name')->all());
        $this->assertFalse($picks->first()->exact);
        $this->assertSame('Animation, picked for watching with children.', $picks->first()->reason);
    }

    public function test_popular_titles_step_in_when_nothing_matches(): void
    {
        $this->mockCatalog(collect(), collect([new Title(1, 'Crowd Pleaser', '', runtime: 200)]));

        $this->get(route('mood', ['feeling' => 'comforting', 'company' => 'alone', 'time' => 'short']))
            ->assertOk()
            ->assertSee('Crowd Pleaser')
            ->assertSee('Nothing fits exactly')
            ->assertSee('Longer than you asked for, at 3h 20m.');
    }

    public function test_an_empty_catalog_still_gives_a_page(): void
    {
        $this->mockCatalog(collect(), collect());

        $this->get(route('mood', ['feeling' => 'comforting', 'company' => 'alone', 'time' => 'short']))
            ->assertOk()
            ->assertSee('No titles could be found');
    }

    public function test_incomplete_or_invalid_answers_return_to_the_form(): void
    {
        $this->get(route('mood', ['feeling' => 'funny']))
            ->assertRedirect(route('mood'))
            ->assertSessionHasErrors(['company', 'time']);

        $this->get(route('mood', ['feeling' => ['funny'], 'company' => 'aliens', 'time' => 'short']))
            ->assertRedirect(route('mood'))
            ->assertSessionHasErrors(['feeling', 'company']);

        $this->followingRedirects()
            ->get(route('mood', ['feeling' => 'funny']))
            ->assertOk()
            ->assertSee('Choose who is watching.');
    }

    public function test_reasons_state_facts_about_the_title(): void
    {
        $title = new Title(1, 'Dad Rock', '', runtime: 90, genres: [35 => 'Comedy', 18 => 'Drama'], cast: [
            new CastMember(1, 'Ada Pine', 'Marlow'),
            new CastMember(2, 'Zed Moss', 'Juno'),
        ]);
        $answers = new MoodAnswers(Feeling::Funny, Company::Friends, Time::Short);
        $writer = new ReasonWriter;

        $this->assertSame('Comedy that ends 30 minutes before your two hours are up.', $writer->write($title, $answers, 0));
        $this->assertSame('Comedy with Ada Pine and Zed Moss.', $writer->write($title, $answers, 1));
        $this->assertSame('Both comedy and drama.', $writer->write($title, $answers, 2));
    }

    private function mockCatalog(Collection $discovered, Collection $popular): void
    {
        $this->mock(Catalog::class, function (MockInterface $catalog) use ($discovered, $popular): void {
            $catalog->shouldReceive('discover')->andReturn($discovered);
            $catalog->shouldReceive('popular')->andReturn($popular);
        });
    }
}
