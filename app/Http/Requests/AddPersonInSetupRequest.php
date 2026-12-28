<?php

namespace App\Http\Requests;

use App\Actions\AddPerson;
use App\Models\Family;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

/**
 * Someone to list in the third step of setup. Their colour is chosen for them, and their birthday can be added later.
 */
class AddPersonInSetupRequest extends AddPersonRequest
{
    /**
     * {@inheritDoc}
     */
    public function rules(): array
    {
        $rules = Arr::only(parent::rules(), ['name', 'role', 'email']);
        $rules['email'][] = Rule::notIn(array_filter(array_column(Family::current()->people_to_add ?? [], 'email')));

        return $rules;
    }

    /**
     * {@inheritDoc}
     */
    public function messages(): array
    {
        return [...parent::messages(), 'email.not_in' => AddPerson::emailTaken()];
    }

    /**
     * {@inheritDoc}
     */
    protected function takenColours(): array
    {
        return Family::current()->takenColours();
    }
}
