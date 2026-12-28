<?php

namespace App\Http\Requests;

use App\Actions\AddPerson;
use App\Concerns\ProfileValidationRules;
use App\Enums\PersonColour;
use App\Enums\Role;
use App\Models\Family;
use App\Models\Person;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AddPersonRequest extends FormRequest
{
    use ProfileValidationRules;

    /**
     * Refuse anyone more than there are colours for, before asking for a colour that nobody could choose.
     *
     * @throws ValidationException
     */
    protected function prepareForValidation(): void
    {
        $most = count(PersonColour::cases());

        if (Person::query()->whereNotNull('colour')->count() >= $most) {
            throw ValidationException::withMessages([
                'colour' => __('Your family already has :most people, which is the most Planner can hold.', ['most' => $most]),
            ]);
        }

        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower($this->input('email'))]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => $this->nameRules(),
            'role' => ['required', Rule::enum(Role::class)],
            'email' => ['exclude_if:role,'.Role::Child->value, 'bail', ...$this->emailRules()],
            'colour' => ['bail', 'required', Rule::enum(PersonColour::class), Rule::unique(Person::class)],
            'birthday' => ['bail', 'nullable', 'date_format:Y-m-d', 'after_or_equal:1900-01-01', 'before_or_equal:'.Family::current()->today()->toDateString()],
        ];
    }

    /**
     * Get the messages that say what to fix.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('Enter a name.'),
            'name.max' => __('Use a shorter name.'),
            'role' => __('Choose what they can do.'),
            'email.required' => __('Enter their email address.'),
            'email.email' => __('Enter an email address, such as nora@example.com.'),
            'email.unique' => AddPerson::emailTaken(),
            'colour' => __('Choose a colour.'),
            'colour.unique' => AddPerson::colourTaken(),
            'birthday.date_format' => __('Enter a real date.'),
            'birthday.after_or_equal' => __('Check the year.'),
            'birthday.before_or_equal' => __('Choose a date that isn’t in the future.'),
        ];
    }
}
