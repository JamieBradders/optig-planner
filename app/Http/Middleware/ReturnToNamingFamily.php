<?php

namespace App\Http\Middleware;

use App\Models\Family;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReturnToNamingFamily
{
    /**
     * Return whoever signs in to the second step of setup until it has been saved, and never after that. They can still sign out.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() === null || $request->routeIs('logout')) {
            return $next($request);
        }

        $isNamed = Family::current()->name !== null;
        $isNaming = $request->routeIs('setup.family', 'setup.family.update');

        if ($isNamed === ! $isNaming) {
            return $next($request);
        }

        // 303 turns whatever was sent into a request for the page.
        return redirect()->route($isNamed ? 'today' : 'setup.family', status: 303);
    }
}
