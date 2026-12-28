<?php

namespace App\Http\Controllers\Settings;

use App\Actions\AddPerson;
use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\ProfileUpdateRequest;
use App\Models\Invite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Show the user's profile settings page.
     */
    public function edit(): Response
    {
        return Inertia::render('settings/profile');
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Saving first takes the database's write lock, so nobody can be invited with the address after it is checked again here.
        DB::transaction(function () use ($request, $user): void {
            $user->fill($request->validated())->save();

            if (Invite::query()->unused()->where('email', $user->email)->exists()) {
                throw ValidationException::withMessages(['email' => AddPerson::emailTaken()]);
            }
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Profile updated.')]);

        return to_route('profile.edit');
    }
}
