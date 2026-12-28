<?php

namespace App\Actions;

use App\Models\Person;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;

class AddPerson
{
    /**
     * Add someone to the family.
     *
     * Their colour was free when it was checked, but someone else may have taken it since. The database refuses the second of the two.
     *
     * @param  array{name: string, role: string, colour: string, birthday?: string|null}  $details
     *
     * @throws ValidationException when the colour has just been taken
     */
    public function add(array $details): Person
    {
        try {
            return Person::query()->create($details);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['colour' => self::colourTaken()]);
        }
    }

    /**
     * What to say when someone else has the colour.
     */
    public static function colourTaken(): string
    {
        return __('That colour has just been taken. Choose another.');
    }
}
