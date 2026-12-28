<?php

namespace App\Http\Controllers;

use App\Actions\AddPerson;
use App\Http\Requests\AddPersonRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class PersonController extends Controller
{
    /**
     * Add someone to the family, and stay on the page they were added from.
     */
    public function store(AddPersonRequest $request, AddPerson $addPerson): RedirectResponse
    {
        /** @var array{name: string, role: string, colour: string, birthday?: string|null, email?: string} $details */
        $details = $request->validated();

        $person = $addPerson->add($details, $this->adult($request));

        if ($person->invite !== null) {
            Inertia::flash('toast', [
                'type' => 'success',
                'message' => __(':name is invited. Send them their link.', ['name' => $person->name]),
                'inviteLink' => $person->invite->url(),
            ]);
        }

        return back();
    }
}
