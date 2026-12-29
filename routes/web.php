<?php

use App\Http\Controllers\FamilyController;
use App\Http\Controllers\InviteController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\PersonInviteController;
use App\Http\Controllers\SetupController;
use App\Http\Controllers\SetupFamilyController;
use App\Http\Controllers\SetupPeopleController;
use App\Http\Controllers\SetupReadyController;
use App\Http\Middleware\EnsureSetupIsOpen;
use App\Models\Family;
use App\Models\Person;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

// Someone who isn't signed in is sent on from Today to sign in.
Route::redirect('/', '/today')->name('home');

Route::middleware(EnsureSetupIsOpen::class)->group(function () {
    Route::get('setup', [SetupController::class, 'create'])->name('setup');
    Route::post('setup', [SetupController::class, 'store'])->name('setup.store');
});

// An invite is the only way to get an account after setup.
Route::get('invite/{token}', [InviteController::class, 'show'])->name('invite');
Route::post('invite/{token}', [InviteController::class, 'accept'])->name('invite.accept');

Route::middleware('auth')->can('update', Family::class)->group(function () {
    Route::get('setup/family', [SetupFamilyController::class, 'edit'])->name('setup.family');
    Route::put('setup/family', [SetupFamilyController::class, 'update'])->name('setup.family.update');
    Route::get('setup/people', [SetupPeopleController::class, 'edit'])->name('setup.people');
    Route::post('setup/people', [SetupPeopleController::class, 'store'])->name('setup.people.add');
    Route::delete('setup/people/{id}', [SetupPeopleController::class, 'destroy'])->name('setup.people.remove');
    Route::post('setup/finish', [SetupPeopleController::class, 'finish'])->name('setup.finish');
    Route::get('setup/ready', SetupReadyController::class)->name('setup.ready');
});

Route::middleware('auth')->group(function () {
    Route::inertia('today', 'today')->name('today');
    Route::inertia('calendar', 'calendar')->name('calendar');
    Route::inertia('chores', 'chores')->name('chores');
    Route::inertia('lists', 'lists')->name('lists');
    Route::get('family', FamilyController::class)->name('family');
    Route::post('family/people', [PersonController::class, 'store'])->can('create', Person::class)->name('people.store');
    Route::post('family/people/{person}/invite', [PersonInviteController::class, 'renew'])->can('invite', 'person')->name('people.invite.renew');
});

// Every shared control on one page, for comparing with the design while developing.
Route::get('look', function (): Response {
    abort_unless(app()->environment(['local', 'testing']), 404);

    return Inertia::render('look');
})->name('look');

require __DIR__.'/settings.php';
