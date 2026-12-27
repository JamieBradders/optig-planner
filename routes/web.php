<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

// Someone who isn't signed in is sent on from Today to sign in.
Route::redirect('/', '/today')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('today', 'today')->name('today');
    Route::inertia('calendar', 'calendar')->name('calendar');
    Route::inertia('chores', 'chores')->name('chores');
    Route::inertia('lists', 'lists')->name('lists');
    Route::inertia('family', 'family')->name('family');
});

// Every shared control on one page, for comparing with the design while developing.
Route::get('look', function (): Response {
    abort_unless(app()->environment(['local', 'testing']), 404);

    return Inertia::render('look');
})->name('look');

require __DIR__.'/settings.php';
