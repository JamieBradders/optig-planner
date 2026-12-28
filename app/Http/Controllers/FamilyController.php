<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\Person;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FamilyController extends Controller
{
    /**
     * Show everyone in the family. Every page is given their names and colours, and this one adds the rest.
     */
    public function __invoke(Request $request): Response
    {
        $timezone = Family::current()->timezone;

        return Inertia::render('family', [
            'details' => Person::query()->with(['user', 'invite'])->orderBy('id')->get()->map(fn (Person $person): array => [
                'id' => $person->id,
                'name' => $person->name,
                'colour' => $person->colour,
                'role' => $person->role,
                'email' => $person->user?->email,
                'birthday' => $person->birthday?->toDateString(),
                'invite' => $person->invite === null ? null : [
                    'expiresOn' => $person->invite->expires_at->setTimezone($timezone)->toDateString(),
                    'isExpired' => $person->invite->isExpired(),
                    // Whoever has the link can join as this person.
                    'link' => $request->user()?->can('invite', $person) ? $person->invite->url() : null,
                ],
            ]),
        ]);
    }
}
