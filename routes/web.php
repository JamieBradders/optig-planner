<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

// Every shared control on one page, for comparing with the design while developing.
Route::get('look', function (): Response {
    abort_unless(app()->environment(['local', 'testing']), 404);

    return Inertia::render('look');
})->name('look');

require __DIR__.'/settings.php';
