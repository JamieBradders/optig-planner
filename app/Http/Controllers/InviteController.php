<?php

namespace App\Http\Controllers;

use App\Actions\AcceptInvite;
use App\Exceptions\InviteDoesNotWork;
use App\Http\Requests\AcceptInviteRequest;
use App\Models\Family;
use App\Models\Invite;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class InviteController extends Controller
{
    /**
     * Show an invited person what they are joining, or tell someone already signed in why they can't use the link.
     *
     * @throws InviteDoesNotWork
     */
    public function show(Request $request, string $token): Response
    {
        $invite = Invite::findWorking($token);
        $user = $request->user();

        if ($user instanceof User) {
            return Inertia::render('invite/signed-in', [
                'invited' => $invite->person->name,
                'signedInAs' => $user->person->name ?? $user->name,
            ]);
        }

        return Inertia::render('invite/join', [
            'token' => $token,
            'family' => Family::current()->name,
            'sender' => $invite->sender->only(['id', 'name', 'colour']),
            'person' => $invite->person->only(['id', 'name', 'colour', 'role']),
            'email' => $invite->email,
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]);
    }

    /**
     * Create the invited person's account, and keep them signed in.
     *
     * @throws InviteDoesNotWork
     */
    public function accept(AcceptInviteRequest $request, AcceptInvite $acceptInvite): RedirectResponse
    {
        /** @var array{name: string, password: string} $details */
        $details = $request->validated();

        Auth::login($acceptInvite->accept($request->invite, $details), remember: true);

        return to_route('today');
    }
}
