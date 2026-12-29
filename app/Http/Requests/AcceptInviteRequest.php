<?php

namespace App\Http\Requests;

use App\Concerns\ProfileValidationRules;
use App\Exceptions\InviteDoesNotWork;
use App\Models\Invite;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rules\Password;

class AcceptInviteRequest extends FormRequest
{
    use ProfileValidationRules;

    /**
     * The invite being accepted.
     */
    public Invite $invite;

    /**
     * Look at the invite before anything sent with it. Someone already signed in is shown the page that tells them so.
     *
     * @throws InviteDoesNotWork
     */
    protected function prepareForValidation(): void
    {
        $token = (string) $this->route('token');
        $this->invite = Invite::findWorking($token);

        if ($this->user() !== null) {
            throw new HttpResponseException(to_route('invite', $token));
        }
    }

    /**
     * Get the validation rules that apply to the request. The email address is the one that was invited, so any other is ignored.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => $this->nameRules(),
            'password' => ['required', 'string', Password::default()],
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
            'name.required' => __('Enter your name.'),
            'name.max' => __('Use a shorter name.'),
            'password.required' => __('Choose a password.'),
            'password.min' => __('Use at least 8 characters.'),
        ];
    }
}
