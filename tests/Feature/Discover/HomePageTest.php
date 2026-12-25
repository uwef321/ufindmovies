<?php

namespace Tests\Feature\Discover;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    use UsesFakeCatalog;

    public function test_it_shows_each_title_once(): void
    {
        $this->useCatalog(14);

        $this->get('/')
            ->assertOk()
            ->assertViewHas('lead', fn ($title) => $title->id === 1)
            ->assertViewHas('nowPlaying', fn ($titles) => $titles->pluck('id')->all() === range(2, 11))
            ->assertViewHas('popular', fn ($titles) => $titles->pluck('id')->all() === [12, 13, 14]);
    }

    public function test_it_leads_into_discover_and_the_mood_finder(): void
    {
        $this->useCatalog(1);

        $this->get('/')
            ->assertSee(route('discover', ['genre' => 18]))
            ->assertSee(route('mood'))
            ->assertDontSee('Now playing');
    }

    public function test_it_explains_an_empty_catalog(): void
    {
        $this->useCatalog();

        $this->get('/')
            ->assertOk()
            ->assertSee('There are no titles to show')
            ->assertDontSee('Now playing');
    }
}
