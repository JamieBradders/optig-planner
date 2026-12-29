<?php

namespace App\Http\Controllers;

use App\Actions\AddPerson;
use App\Actions\EmailInvites;
use App\Enums\EmailFailure;
use App\Http\Requests\AddPersonRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class PersonController extends Controller
{
    /**
     * Add someone to the family, email them their invite if they get one, and stay on the page they were added from.
     */
    public function store(AddPersonRequest $request, AddPerson $addPerson, EmailInvites $emailInvites): RedirectResponse
    {
        /** @var array{name: string, role: string, colour: string, birthday?: string|null, email?: string} $details */
        $details = $request->validated();

        $person = $addPerson->add($details, $this->adult($request));

        if ($person->invite !== null) {
            $failure = $emailInvites->send($person->invite);

            Inertia::flash('toast', [
                'type' => $failure === null ? 'success' : 'warning',
                'message' => match ($failure) {
                    null => __(':name is invited. We’ve emailed them their link.', ['name' => $person->name]),
                    EmailFailure::Off => __(':name is invited, but no email was sent because email isn’t set up. Send them their link.', ['name' => $person->name]),
                    default => __(':name is invited, but the email couldn’t be sent. Send them their link.', ['name' => $person->name]),
                },
                'inviteLink' => $person->invite->url(),
            ]);
        }

        return back();
    }
}
