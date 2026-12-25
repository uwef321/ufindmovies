<?php

namespace Tests\Feature\Discover;

use Tests\TestCase;

class SearchTest extends TestCase
{
    use UsesFakeCatalog;

    public function test_it_lists_matching_titles(): void
    {
        $this->useCatalog(2);

        $this->get('/search?q=picture')
            ->assertOk()
            ->assertSee('2 titles for')
            ->assertSee('Picture 2');
    }

    public function test_a_blank_search_asks_for_a_name(): void
    {
        $this->useCatalog(2);

        $this->get('/search?q=')
            ->assertOk()
            ->assertSee('Type part of a movie or show name.')
            ->assertDontSee('Picture 1');
    }

    public function test_it_escapes_the_term_when_nothing_matches(): void
    {
        $this->useCatalog();

        $this->get('/search?q='.urlencode('<b>lost</b>'))
            ->assertOk()
            ->assertSee('Nothing found for')
            ->assertDontSee('<b>lost</b>', false);
    }

    public function test_it_rejects_a_malformed_term(): void
    {
        $this->useCatalog();

        $this->get('/search?q[]=lost')->assertRedirect(route('search'))->assertSessionHasErrors('q');
        $this->getJson('/search/suggestions?q='.str_repeat('a', 101))->assertUnprocessable();
    }

    public function test_it_suggests_a_short_list_of_titles(): void
    {
        $this->useCatalog(9);

        $this->getJson('/search/suggestions?q=pic')
            ->assertOk()
            ->assertJsonCount(6)
            ->assertJsonPath('0', [
                'type' => 'movie',
                'id' => 1,
                'name' => 'Picture 1',
                'year' => 2020,
                'url' => route('titles.show', ['type' => 'movie', 'id' => 1]),
            ]);
    }

    public function test_a_blank_term_has_no_suggestions(): void
    {
        $this->useCatalog(9);

        $this->getJson('/search/suggestions')->assertOk()->assertExactJson([]);
    }
}
