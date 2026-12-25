<?php

namespace App\Http\Controllers;

use App\Moods\MoodFinder;
use App\Moods\MoodRequest;
use Illuminate\Contracts\View\View;

class MoodController extends Controller
{
    public function index(MoodRequest $request, MoodFinder $finder): View
    {
        $answers = $request->answers();

        return view('mood.index', [
            'answers' => $answers,
            'picks' => $answers ? $finder->picks($answers) : collect(),
        ]);
    }
}
