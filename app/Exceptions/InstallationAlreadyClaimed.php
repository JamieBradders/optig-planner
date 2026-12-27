<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Contracts\Debug\ShouldntReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Someone opened or submitted setup after the installation was claimed, perhaps at the same moment as someone else.
 */
class InstallationAlreadyClaimed extends Exception implements ShouldntReport
{
    /**
     * Send someone signed in to the app, and tell anyone else how to get in.
     */
    public function render(Request $request): RedirectResponse
    {
        if ($request->user() !== null) {
            return to_route('today');
        }

        return to_route('login')->with(
            'status',
            __('Someone has already set up Planner. Sign in, or ask an adult for an invite.'),
        );
    }
}
