<?php

namespace Tests\Feature\People;

use App\Catalog\Catalog;
use App\Data\Title;
use Illuminate\Support\Facades\Blade;
use Mockery\MockInterface;
use Tests\TestCase;

class SavedTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_the_page_explains_itself_without_titles_or_scripts(): void
    {
        $this->get(route('saved'))
            ->assertOk()
            ->assertSee('You have not saved anything yet')
            ->assertSee('needs JavaScript')
            ->assertSee(route('saved.titles'));
    }

    public function test_known_titles_come_back_in_the_order_asked(): void
    {
        $this->mockTitles();

        $this->get(route('saved.titles', ['ids' => ['tv:5', 'movie:3', 'tv:5']]))
            ->assertOk()
            ->assertSeeInOrder(['data-save="tv:5"', 'data-save="movie:3"'], false)
            ->assertDontSee('<html', false);
    }

    public function test_unknown_and_malformed_ids_are_skipped(): void
    {
        $this->mock(Catalog::class, function (MockInterface $catalog): void {
            $catalog->shouldReceive('find')->once()->with('movie', 404)->andReturnNull();
        });

        $this->get(route('saved.titles', ['ids' => ['movie:404', 'book:1', 'movie:x', 'tv:-1', '', ['movie:2']]]))
            ->assertOk()
            ->assertDontSee('data-save');

        $this->get('/saved/titles?ids=nonsense')->assertOk();
        $this->get('/saved/titles')->assertOk();
    }

    public function test_at_most_sixty_titles_are_returned(): void
    {
        $this->mockTitles();

        $content = $this->get(route('saved.titles', [
            'ids' => array_map(fn (int $id): string => "movie:{$id}", range(1, 70)),
        ]))->assertOk()->getContent();

        $this->assertSame(60, substr_count($content, 'data-save='));
    }

    public function test_the_save_button_follows_the_contract(): void
    {
        $html = Blade::render('<x-save-button :title="$title" />', ['title' => new Title(9, 'Night "Owl"', '', type: 'tv')]);

        $this->assertStringContainsString('data-save="tv:9"', $html);
        $this->assertStringContainsString('aria-pressed="false"', $html);
        $this->assertStringContainsString('aria-label="Save Night &quot;Owl&quot;"', $html);
    }

    private function mockTitles(): void
    {
        $this->mock(Catalog::class, fn (MockInterface $catalog) => $catalog
            ->shouldReceive('find')
            ->andReturnUsing(fn (string $type, int $id): Title => new Title($id, "Title {$id}", '', type: $type)));
    }
}
