<?php

namespace App\Actions;

use App\Enums\PersonColour;
use App\Enums\Role;
use App\Exceptions\InstallationAlreadyClaimed;
use App\Models\Family;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class ClaimInstallation
{
    /**
     * Whether nobody has claimed this installation yet. The family counts too, so that deleting the last account doesn't open it again.
     */
    public function isOpen(): bool
    {
        return User::query()->doesntExist() && Family::query()->doesntExist();
    }

    /**
     * Create the family, its first adult and their account.
     *
     * The family is written first. That takes the database's write lock, so a second person waits here, and is then refused because
     * there can only be one family. Reading anything first would let both of them past.
     *
     * @param  array{name: string, email: string, password: string}  $details
     *
     * @throws InstallationAlreadyClaimed
     */
    public function claim(array $details): User
    {
        return DB::transaction(function () use ($details): User {
            try {
                Family::query()->forceCreate(['id' => Family::ONLY_ID]);
            } catch (UniqueConstraintViolationException) {
                throw new InstallationAlreadyClaimed;
            }

            $user = User::query()->create($details);

            $user->person()->create([
                'name' => $details['name'],
                'role' => Role::Adult,
                'colour' => PersonColour::Sky,
            ]);

            return $user;
        });
    }
}
