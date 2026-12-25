<?php

namespace Tests\Feature\Catalog;

use App\Data\Person;
use App\Data\Title;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ArtworkTest extends TestCase
{
    public function test_a_picture_is_used_when_there_is_one(): void
    {
        $title = new Title(1, 'Night Train', '', poster: 'https://images.test/a.jpg');
        $person = new Person(1, 'Ana Bell', photo: 'https://images.test/b.jpg');

        $this->assertStringContainsString('src="https://images.test/a.jpg"', $this->poster($title));
        $this->assertStringContainsString('src="https://images.test/b.jpg"', $this->portrait($person));
    }

    #[DataProvider('genres')]
    public function test_every_genre_has_artwork(int $genre): void
    {
        foreach (range(1, 12) as $id) {
            $poster = $this->poster(new Title($id, 'Night Train', '', genres: [$genre => 'Genre']));

            $this->assertStringContainsString('<svg', $poster);
            $this->assertStringContainsString('Night Train', $poster);
        }
    }

    public function test_artwork_is_stable_and_differs_between_titles(): void
    {
        $first = new Title(1, 'Same', '', genres: [18 => 'Drama']);
        $second = new Title(2, 'Same', '', genres: [18 => 'Drama']);

        $this->assertSame($this->poster($first), $this->poster($first));
        $this->assertNotSame($this->poster($first), $this->poster($second));
    }

    public function test_portraits_are_drawn_and_names_are_escaped(): void
    {
        foreach (range(1, 24) as $id) {
            $portrait = $this->portrait(new Person($id, '<b>Ana</b>'));

            $this->assertStringContainsString('<svg', $portrait);
            $this->assertStringNotContainsString('<b>', $portrait);
        }
    }

    public static function genres(): array
    {
        return array_map(fn (int $genre): array => [$genre], [28, 12, 16, 35, 80, 18, 14, 27, 9648, 10749, 878, 53, 99]);
    }

    private function poster(Title $title): string
    {
        return Blade::render('<x-poster :title="$title" />', ['title' => $title]);
    }

    private function portrait(Person $person): string
    {
        return Blade::render('<x-portrait :person="$person" />', ['person' => $person]);
    }
}
