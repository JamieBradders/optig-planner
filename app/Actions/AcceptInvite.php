<?php

namespace App\Actions;

use App\Exceptions\InviteDoesNotWork;
use App\Models\Invite;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class AcceptInvite
{
    /**
     * Create the invited person's account, which uses up the invite.
     *
     * The invite is marked as used first. That takes the database's write lock and only works once, so of two people who submit the same
     * link at the same moment, the second is refused.
     *
     * @param  array{name: string, password: string}  $details
     *
     * @throws InviteDoesNotWork when it has expired, or has just been used or replaced
     */
    public function accept(Invite $invite, array $details): User
    {
        return DB::transaction(function () use ($invite, $details): User {
            $isAccepted = Invite::query()->working()
                ->where('token_hash', $invite->token_hash)
                ->update(['used_at' => now()]) === 1;

            if (! $isAccepted) {
                throw new InviteDoesNotWork;
            }

            try {
                $user = User::query()->create([...$details, 'email' => $invite->email]);
            } catch (UniqueConstraintViolationException) {
                throw new InviteDoesNotWork;
            }

            $invite->person->fill(['name' => $details['name']])->user()->associate($user)->save();

            return $user;
        });
    }
}
