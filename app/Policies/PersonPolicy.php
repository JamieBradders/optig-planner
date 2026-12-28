<?php

namespace App\Policies;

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
}
