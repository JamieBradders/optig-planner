<?php

namespace App\Http\Requests;

use App\Enums\FirstDayOfWeek;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NameFamilyRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request. A device can be set to a time zone that isn't a city, such as Etc/GMT+5, so those are accepted too.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'timezone' => ['required', 'string', 'timezone:all_with_bc'],
            'first_day_of_week' => ['required', Rule::enum(FirstDayOfWeek::class)],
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
            'name.required' => __('Enter a name for your family.'),
            'timezone' => __('Choose a time zone.'),
            'first_day_of_week' => __('Choose the day your week starts on.'),
        ];
    }
}
