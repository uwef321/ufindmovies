<?php

namespace App\Http\Controllers;

use App\Catalog\Catalog;
use App\Data\Person;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class PersonController extends Controller
{
    public function __construct(private readonly Catalog $catalog) {}

    public function index(): View
    {
        $letters = $this->catalog->people()
            ->sortBy(fn (Person $person): string => Str::lower(Str::ascii($person->name)))
            ->groupBy(fn (Person $person): string => $this->letter($person));

        return view('people.index', ['letters' => $letters]);
    }

    public function show(string $id): View
    {
        $person = $this->catalog->person((int) $id) ?? abort(404);

        return view('people.show', [
            'person' => $person,
            'credits' => $person->credits->sortByDesc('year')->values(),
        ]);
    }

    private function letter(Person $person): string
    {
        $letter = Str::upper(Str::substr(Str::ascii($person->name), 0, 1));

        return ctype_alpha($letter) ? $letter : '#';
    }
}
