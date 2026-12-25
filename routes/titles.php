<?php

use App\Http\Controllers\TitleController;
use Illuminate\Support\Facades\Route;

Route::get('/{type}/{id}', [TitleController::class, 'show'])
    ->whereIn('type', ['movie', 'tv'])
    ->whereNumber('id')
    ->name('titles.show');
