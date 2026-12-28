<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Inertia\Inertia;
use Inertia\Response;

class FamilyController extends Controller
{
    /**
     * Show everyone in the family. Every page is given their names and colours, and this one adds the rest.
     */
    public function __invoke(): Response
    {
        return Inertia::render('family', [
            'details' => Person::query()->with('user')->orderBy('id')->get()->map(fn (Person $person): array => [
                'id' => $person->id,
                'name' => $person->name,
                'colour' => $person->colour,
                'role' => $person->role,
                'email' => $person->user?->email,
                'birthday' => $person->birthday?->toDateString(),
            ]),
        ]);
    }
}
