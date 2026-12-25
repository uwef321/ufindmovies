<?php

namespace Tests\Feature\People;

use App\Catalog\Catalog;
use App\Data\CastMember;
use App\Data\Person;
use App\Data\Title;
use Mockery\MockInterface;
use Tests\TestCase;

class PeopleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_the_index_groups_people_under_letters(): void
    {
        $this->mock(Catalog::class, fn (MockInterface $catalog) => $catalog
            ->shouldReceive('people')->andReturn(collect([new Person(2, 'Zed Moss'), new Person(3, 'Åsa Lind'), new Person(1, 'Ada Pine'), new Person(4, '50 Cent')])));

        $this->get(route('people.index'))
            ->assertOk()
            ->assertSeeInOrder(['>#<', '50 Cent', '>A<', 'Ada Pine', 'Åsa Lind', '>Z<', 'Zed Moss'], false)
            ->assertSee(route('people.show', 1));
    }

    public function test_the_index_handles_an_empty_catalog(): void
    {
        $this->mock(Catalog::class, fn (MockInterface $catalog) => $catalog
            ->shouldReceive('people')->andReturn(collect()));

        $this->get(route('people.index'))->assertOk()->assertSee('No names are listed');
    }

    public function test_a_profile_shows_facts_and_the_newest_work_first(): void
    {
        $this->mockPerson(new Person(
            id: 7,
            name: 'Ada Pine',
            biography: "First part.\n\nSecond part.",
            birthday: '1980-04-02',
            birthplace: 'Porto',
            credits: collect([
                new Title(1, 'Undated Work', ''),
                new Title(2, 'Early Work', '', year: 1999),
                new Title(3, 'Late Work', '', year: 2020, cast: [new CastMember(7, 'Ada Pine', 'Captain Iris')]),
            ]),
        ));

        $this->get(route('people.show', 7))
            ->assertOk()
            ->assertSee('2 April 1980')
            ->assertSee('Porto')
            ->assertSee('<p>Second part.</p>', false)
            ->assertSee('Captain Iris')
            ->assertSee('3 titles')
            ->assertSeeInOrder(['Late Work', 'Early Work', 'Undated Work']);
    }

    public function test_a_profile_copes_with_missing_facts(): void
    {
        $this->mockPerson(new Person(7, 'Ada Pine'));

        $this->get(route('people.show', 7))
            ->assertOk()
            ->assertSee('No biography has been written yet.')
            ->assertSee('No films or shows are listed')
            ->assertDontSee('<dt', false);
    }

    public function test_unknown_people_are_not_found(): void
    {
        $this->get('/people/1')->assertNotFound();
        $this->get('/people/99999999999999999999999')->assertNotFound();
        $this->get('/people/ada')->assertNotFound();
    }

    private function mockPerson(Person $person): void
    {
        $this->mock(Catalog::class, fn (MockInterface $catalog) => $catalog
            ->shouldReceive('person')->with($person->id)->andReturn($person));
    }
}
