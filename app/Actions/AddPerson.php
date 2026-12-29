<?php

namespace App\Actions;

use App\Enums\PersonColour;
use App\Enums\Role;
use App\Models\Invite;
use App\Models\Person;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AddPerson
{
    /**
     * Add someone to the family, and invite them unless they are a child.
     *
     * Their colour and email address were free when they were checked, but someone else may have taken them since. The database refuses
     * the second of two colours. Writing the person first takes its write lock, so nobody can take the email address after it is checked
     * again here.
     *
     * @param  array{name: string, role: string, colour: string, birthday?: string|null, email?: string}  $details
     *
     * @throws ValidationException when the colour or the email address has just been taken
     */
    public function add(array $details, Person $addedBy): Person
    {
        return DB::transaction(function () use ($details, $addedBy): Person {
            try {
                $person = Person::query()->create($details);
            } catch (UniqueConstraintViolationException) {
                throw ValidationException::withMessages(['colour' => self::colourTaken()]);
            }

            if ($person->role !== Role::Child) {
                $this->invite($person, $details['email'] ?? '', $addedBy);
            }

            return $person;
        });
    }

    /**
     * What to say when someone else has the colour.
     */
    public static function colourTaken(): string
    {
        return __('That colour has just been taken. Choose another.');
    }

    /**
     * What to say when every colour is taken.
     */
    public static function familyFull(): string
    {
        return __('Your family already has :most people, which is the most Planner can hold.', ['most' => count(PersonColour::cases())]);
    }

    /**
     * What to say when someone else has the email address.
     */
    public static function emailTaken(): string
    {
        return __('Someone in your family already uses that email address.');
    }

    /**
     * Give someone an invite to create their account with.
     *
     * @throws ValidationException when the email address has just been taken
     */
    private function invite(Person $person, string $email, Person $sender): void
    {
        if (User::query()->where('email', $email)->exists() || Invite::query()->unused()->where('email', $email)->exists()) {
            throw ValidationException::withMessages(['email' => self::emailTaken()]);
        }

        $invite = $person->invite()->make(['email' => $email])->issueFrom($sender);
        $invite->save();
        $person->setRelation('invite', $invite);
    }
}
