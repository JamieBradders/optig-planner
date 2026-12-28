<?php

namespace App\Http\Controllers;

use App\Actions\AddPerson;
use App\Http\Requests\AddPersonRequest;
use Illuminate\Http\RedirectResponse;

class PersonController extends Controller
{
    /**
     * Add someone to the family, and stay on the page they were added from.
     */
    public function store(AddPersonRequest $request, AddPerson $addPerson): RedirectResponse
    {
        /** @var array{name: string, role: string, colour: string, birthday?: string|null} $details */
        $details = $request->validated();

        $addPerson->add($details);

        return back();
    }
}
