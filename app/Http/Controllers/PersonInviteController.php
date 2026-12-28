<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PersonInviteController extends Controller
{
    /**
     * Replace the link in someone's invite and restart its 7 days.
     */
    public function renew(Request $request, Person $person): RedirectResponse
    {
        $invite = $person->invite;

        Inertia::flash('toast', $invite?->renewFrom($this->adult($request)) === true ? [
            'type' => 'success',
            'message' => __('The invite for :name is renewed. Send them their new link, because the old one doesn’t work any more.', ['name' => $person->name]),
            'inviteLink' => $invite->url(),
        ] : [
            'type' => 'error',
            'message' => __(':name has no invite to renew. They may have just joined.', ['name' => $person->name]),
        ]);

        return back();
    }
}
