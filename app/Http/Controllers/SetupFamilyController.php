<?php

namespace App\Http\Controllers;

use App\Http\Requests\NameFamilyRequest;
use App\Models\Family;
use DateTimeZone;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SetupFamilyController extends Controller
{
    /**
     * Show the second step of setup, which names the family.
     */
    public function edit(): Response
    {
        return Inertia::render('setup/family', [
            'timeZones' => DateTimeZone::listIdentifiers(),
        ]);
    }

    /**
     * Save the family's details, which opens the rest of the app.
     */
    public function update(NameFamilyRequest $request): RedirectResponse
    {
        Family::current()->update($request->validated());

        return to_route('today');
    }
}
