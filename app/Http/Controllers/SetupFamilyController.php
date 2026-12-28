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
            'family' => Family::current()->only(['name', 'timezone', 'first_day_of_week']),
            'timeZones' => DateTimeZone::listIdentifiers(),
        ]);
    }

    /**
     * Save the family's details, which opens the third step.
     */
    public function update(NameFamilyRequest $request): RedirectResponse
    {
        Family::change(function (Family $family) use ($request): void {
            $family->fill($request->validated());
            $family->people_to_add ??= [];
        });

        return to_route('setup.people');
    }
}
