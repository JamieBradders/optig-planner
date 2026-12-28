<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * The adult who is signed in. Only for what a policy has already kept to adults, who are always someone in the family.
     */
    protected function adult(Request $request): Person
    {
        return $request->user()->person()->sole();
    }
}
