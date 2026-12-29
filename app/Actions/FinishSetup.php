<?php

namespace App\Actions;

use App\Models\Family;
use App\Models\Person;

class FinishSetup
{
    public function __construct(private AddPerson $addPerson) {}

    /**
     * Add everyone listed in the third step of setup, invite those who will sign in, and close setup for good. Nobody else can have
     * been added since the list was made, because the rest of Planner is closed until now.
     *
     * @return list<Person> Who was invited
     */
    public function finish(Person $adult): array
    {
        return Family::change(function (Family $family) use ($adult): array {
            $invited = [];

            foreach ($family->people_to_add ?? [] as $details) {
                $person = $this->addPerson->add([...$details, 'email' => $details['email'] ?? ''], $adult);

                if ($person->invite !== null) {
                    $invited[] = $person;
                }
            }

            $family->people_to_add = null;

            return $invited;
        });
    }
}
