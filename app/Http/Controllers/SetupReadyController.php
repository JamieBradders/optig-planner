<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SetupReadyController extends Controller
{
    /**
     * What the session holds from finishing setup until the rest of Planner is opened. Phones often reload the page after someone has
     * switched to another app to send a link. It says whether email was on, and the ids of the people who were emailed their link.
     */
    public const SESSION_KEY = 'setup.ready';

    /**
     * Show the last page of setup, with a link for everyone who was invited.
     */
    public function __invoke(Request $request): Response|RedirectResponse
    {
        /** @var array{isEmailOn: bool, emailed: list<int>}|null $result */
        $result = $request->session()->get(self::SESSION_KEY);

        if ($result === null) {
            return to_route('today');
        }

        return Inertia::render('setup/ready', [
            'isEmailOn' => $result['isEmailOn'],
            'invited' => Person::query()->whereHas('invite')->with('invite')->orderBy('id')->get()->map(fn (Person $person): array => [
                'id' => $person->id,
                'name' => $person->name,
                'colour' => $person->colour,
                'email' => $person->invite?->email,
                'link' => $person->invite?->url(),
                'isEmailed' => in_array($person->id, $result['emailed'], true),
            ]),
        ]);
    }
}
