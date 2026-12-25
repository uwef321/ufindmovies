<?php

use App\Http\Controllers\MoodController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\SavedController;
use Illuminate\Support\Facades\Route;

Route::get('/people', [PersonController::class, 'index'])->name('people.index');
Route::get('/people/{id}', [PersonController::class, 'show'])->whereNumber('id')->name('people.show');
Route::get('/mood', [MoodController::class, 'index'])->name('mood');
Route::get('/saved', [SavedController::class, 'index'])->name('saved');
Route::get('/saved/titles', [SavedController::class, 'titles'])->name('saved.titles');
