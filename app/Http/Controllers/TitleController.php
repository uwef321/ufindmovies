<?php

namespace App\Http\Controllers;

use App\Catalog\Catalog;
use Illuminate\Contracts\View\View;

class TitleController extends Controller
{
    public function show(Catalog $catalog, string $type, int $id): View
    {
        $title = $catalog->find($type, $id) ?? abort(404);

        return view('titles.show', [
            'title' => $title,
            'similar' => $catalog->similar($type, $id),
        ]);
    }
}
