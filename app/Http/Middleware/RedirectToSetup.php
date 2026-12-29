<?php

namespace App\Http\Middleware;

use App\Actions\ClaimInstallation;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectToSetup
{
    public function __construct(private ClaimInstallation $claimInstallation) {}

    /**
     * Send every address to setup until someone has claimed the installation. The health check still answers.
     *
     * This runs before routing, so that it also covers addresses that don't exist.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('setup', 'up') || ! $this->claimInstallation->isOpen()) {
            return $next($request);
        }

        // 303 turns whatever was sent into a request for the page.
        return redirect()->route('setup', status: 303);
    }
}
