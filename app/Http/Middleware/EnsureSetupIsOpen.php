<?php

namespace App\Http\Middleware;

use App\Actions\ClaimInstallation;
use App\Exceptions\InstallationAlreadyClaimed;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSetupIsOpen
{
    public function __construct(private ClaimInstallation $claimInstallation) {}

    /**
     * Refuse setup before anything sent to it is looked at, so that it can't be used to find out who has an account.
     *
     * @param  Closure(Request): Response  $next
     *
     * @throws InstallationAlreadyClaimed
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->claimInstallation->isOpen()) {
            throw new InstallationAlreadyClaimed;
        }

        return $next($request);
    }
}
