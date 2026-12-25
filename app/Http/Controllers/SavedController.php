<?php

namespace App\Http\Controllers;

use App\Catalog\Catalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SavedController extends Controller
{
    private const LIMIT = 60;

    public function __construct(private readonly Catalog $catalog) {}

    public function index(): View
    {
        return view('saved.index');
    }

    public function titles(Request $request): View
    {
        $titles = $request->collect('ids')
            ->filter(fn (mixed $id): bool => is_string($id) && preg_match('/\A(movie|tv):\d{1,18}\z/', $id) === 1)
            ->unique()
            ->take(self::LIMIT)
            ->map(function (string $saved) {
                [$type, $id] = explode(':', $saved);

                return $this->catalog->find($type, (int) $id);
            })
            ->filter();

        return view('saved.titles', ['titles' => $titles]);
    }
}
