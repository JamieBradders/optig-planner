<?php

namespace App\Policies;

use App\Models\Person;
use App\Models\User;

class PersonPolicy
{
    /**
     * Determine whether someone can add a person to the family.
     */
    public function create(User $user): bool
    {
        return $user->isAdult();
    }

    /**
     * Determine whether someone can copy a person's invite link, or renew it.
     */
    public function invite(User $user, Person $person): bool
    {
        return $user->isAdult();
    }
}
