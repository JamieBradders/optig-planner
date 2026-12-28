<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Contracts\Debug\ShouldntReport;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * Someone opened or submitted an invite that has expired, been used or been replaced. All three look the same to them.
 */
class InviteDoesNotWork extends Exception implements ShouldntReport
{
    /**
     * Tell them to ask for another, or to sign in if they have already joined.
     */
    public function render(Request $request): Response
    {
        return Inertia::render('invite/expired')->toResponse($request)->setStatusCode(Response::HTTP_GONE);
    }
}
