<?php

namespace App\Http\Middleware;

use App\Http\Controllers\SetupReadyController;
use App\Models\Family;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KeepToSetupSteps
{
    /**
     * Return whoever signs in to the second step of setup until it is saved, and then to the third until it is finished. Both close for
     * good after that, and the last page closes when they open anything else. They can always sign out.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() === null || $request->routeIs('logout')) {
            return $next($request);
        }

        $family = Family::current();

        [$isAllowed, $elsewhere] = match (true) {
            $family->name === null => [$request->routeIs('setup.family', 'setup.family.update'), 'setup.family'],
            $family->isAddingPeople() => [$request->routeIs('setup.*'), 'setup.people'],
            default => [$request->routeIs('setup.ready') || ! $request->routeIs('setup.*'), 'today'],
        };

        if (! $isAllowed) {
            // 303 turns whatever was sent into a request for the page.
            return redirect()->route($elsewhere, status: 303);
        }

        if (! $request->routeIs('setup.ready')) {
            $request->session()->forget(SetupReadyController::SESSION_KEY);
        }

        return $next($request);
    }
}
