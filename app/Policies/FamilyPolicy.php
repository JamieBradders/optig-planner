<?php

namespace App\Policies;

use App\Models\User;

class FamilyPolicy
{
    /**
     * Determine whether someone can change the family's name, time zone and first day of the week.
     */
    public function update(User $user): bool
    {
        return $user->isAdult();
    }
}
