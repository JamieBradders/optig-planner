<?php

namespace App\Http\Controllers;

use App\Actions\ClaimInstallation;
use App\Http\Requests\ClaimInstallationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class SetupController extends Controller
{
    /**
     * Show the first step of setup, which creates the first account.
     */
    public function create(): Response
    {
        return Inertia::render('setup/account', [
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]);
    }

    /**
     * Create the first account, and keep its owner signed in.
     */
    public function store(ClaimInstallationRequest $request, ClaimInstallation $claimInstallation): RedirectResponse
    {
        /** @var array{name: string, email: string, password: string} $details */
        $details = $request->validated();

        Auth::login($claimInstallation->claim($details), remember: true);

        return to_route('setup.family');
    }
}
