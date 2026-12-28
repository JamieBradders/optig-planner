<?php

namespace App\Http\Controllers;

use App\Actions\FinishSetup;
use App\Http\Requests\AddPersonInSetupRequest;
use App\Models\Family;
use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SetupPeopleController extends Controller
{
    /**
     * Show the third step of setup, which lists the people to add.
     */
    public function edit(): Response
    {
        return Inertia::render('setup/people', [
            'family' => Person::query()->with(['user', 'invite'])->orderBy('id')->get()->map(fn (Person $person): array => [
                'id' => $person->id,
                'name' => $person->name,
                'colour' => $person->colour,
                'role' => $person->role,
                'email' => $person->user->email ?? $person->invite?->email,
            ]),
            'added' => Family::current()->people_to_add,
        ]);
    }

    /**
     * Put someone on the list. Nobody is created or invited until setup is finished.
     */
    public function store(AddPersonInSetupRequest $request): RedirectResponse
    {
        /** @var array{name: string, role: string, email?: string} $details */
        $details = $request->validated();

        Family::change(fn (Family $family) => $family->listPerson($details));

        return to_route('setup.people');
    }

    /**
     * Take someone off the list. Nothing happens if they are no longer on it.
     */
    public function destroy(string $id): RedirectResponse
    {
        Family::change(fn (Family $family) => $family->unlistPerson($id));

        return to_route('setup.people');
    }

    /**
     * Add everyone on the list, which closes setup.
     */
    public function finish(Request $request, FinishSetup $finishSetup): RedirectResponse
    {
        if (! $finishSetup->finish($this->adult($request))) {
            return to_route('today');
        }

        $request->session()->put(SetupReadyController::SESSION_KEY, true);

        return to_route('setup.ready');
    }
}
