<?php

namespace App\Http\Controllers;

use App\Actions\EmailInvites;
use App\Enums\EmailFailure;
use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PersonInviteController extends Controller
{
    /**
     * Replace the link in someone's invite, restart its 7 days and email it to them.
     */
    public function renew(Request $request, Person $person, EmailInvites $emailInvites): RedirectResponse
    {
        $invite = $person->invite;

        if ($invite?->renewFrom($this->adult($request)) !== true) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => __(':name has no invite to renew. They may have just joined.', ['name' => $person->name]),
            ]);

            return back();
        }

        $failure = $emailInvites->send($invite);

        Inertia::flash('toast', [
            'type' => $failure === null ? 'success' : 'warning',
            'message' => match ($failure) {
                null => __('The invite for :name is renewed. We’ve emailed them their new link, because the old one doesn’t work any more.', ['name' => $person->name]),
                EmailFailure::Off => __('The invite for :name is renewed, but no email was sent because email isn’t set up. Send them their new link, because the old one doesn’t work any more.', ['name' => $person->name]),
                default => __('The invite for :name is renewed, but the email couldn’t be sent. Send them their new link, because the old one doesn’t work any more.', ['name' => $person->name]),
            },
            'inviteLink' => $invite->url(),
        ]);

        return back();
    }
}
