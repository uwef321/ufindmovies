<?php

namespace Tests\Feature\Discover;

use Illuminate\Foundation\Testing\Concerns\InteractsWithViews;
use Tests\TestCase;

class ListingTest extends TestCase
{
    use InteractsWithViews;
    use UsesFakeCatalog;

    public function test_each_title_is_one_list_item_with_one_save_button(): void
    {
        $html = (string) $this->blade('<x-discover.listing :titles="$titles" data-list />', ['titles' => $this->titles(3)]);

        $this->assertStringContainsString('<ul data-list', $html);
        $this->assertSame(3, substr_count($html, '<li'));
        $this->assertSame(3, substr_count($html, 'data-save='));
    }

    public function test_it_accepts_an_empty_collection(): void
    {
        $this->blade('<x-discover.listing :titles="$titles" hidden />', ['titles' => collect()])
            ->assertSee('<ul hidden', false)
            ->assertDontSee('<li', false);
    }
}
