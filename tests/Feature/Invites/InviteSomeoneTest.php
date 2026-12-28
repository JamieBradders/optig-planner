<?php

use App\Enums\Role;
use App\Models\Family;
use App\Models\Invite;
use App\Models\Person;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * What an adult fills in to invite someone.
 *
 * @param  array<string, string|null>  $details
 * @return array<string, string|null>
 */
function inviteDetails(array $details = []): array
{
    return ['name' => 'Nora', 'role' => 'teenager', 'email' => 'nora@example.com', 'colour' => 'purple', 'birthday' => '2012-09-02', ...$details];
}

test('an adult invites someone, who is in the family at once without an account', function (string $role) {
    $this->travelTo('2026-12-23 14:40:00');
    $sam = signInAs(Role::Adult);

    $this->from('/calendar')->post(route('people.store'), inviteDetails(['role' => $role]))
        ->assertSessionHasNoErrors()
        ->assertRedirect('/calendar');

    $nora = Person::query()->where('name', 'Nora')->sole();

    $this->get(route('family'))->assertInertia(fn (Assert $page) => $page
        ->where('details.0.id', $sam->id)
        ->where('details.0.invite', null)
        ->where('details.1.id', $nora->id)
        ->where('details.1.role', $role)
        ->where('details.1.invite.expiresOn', '2026-12-30')
        ->where('details.1.invite.isExpired', false)
        ->where('people.0.isInvited', false)
        ->where('people.1.isInvited', true));
    $this->assertDatabaseCount('users', 1);
})->with(['teenager', 'adult']);

test('the day an invite expires is the date where the family lives', function () {
    $sam = signInAs(Role::Adult);
    Family::current()->update(['timezone' => 'Pacific/Auckland']);
    $this->travelTo('2026-12-23 13:00:00 UTC');
    Invite::factory()->for($sam, 'sender')->create();

    $this->get(route('family'))->assertInertia(fn (Assert $page) => $page->where('details.1.invite.expiresOn', '2026-12-31'));
});

test('an email address that is missing or wrong is explained', function (?string $email, string $message) {
    signInAs(Role::Adult);

    $this->post(route('people.store'), inviteDetails(['email' => $email]))->assertSessionHasErrors(['email' => $message]);

    $this->assertDatabaseCount('people', 1);
})->with([
    'missing' => [null, 'Enter their email address.'],
    'wrong' => ['nora', 'Enter an email address, such as nora@example.com.'],
]);

test('an email address that someone in the family uses is refused', function (string $email) {
    $sam = signInAs(Role::Adult);
    $sam->user->update(['email' => 'sam@example.com']);
    Invite::factory()->for($sam, 'sender')->create(['email' => 'priya@example.com']);
    Invite::factory()->for($sam, 'sender')->expired()->create(['email' => 'alex@example.com']);

    $this->post(route('people.store'), inviteDetails(['email' => $email]))
        ->assertSessionHasErrors(['email' => 'Someone in your family already uses that email address.']);

    $this->assertDatabaseCount('people', 3);
})->with([
    'an account' => 'sam@example.com',
    'an account, in capitals' => 'SAM@example.com',
    'an invite' => 'Priya@example.com',
    'an invite that expired' => 'alex@example.com',
]);

test('two people invited at the same moment can not share an email address', function () {
    $sam = signInAs(Role::Adult);
    $isFirst = true;

    // Someone else's invite is saved after this one was checked, and just before it is written.
    DB::connection()->beforeStartingTransaction(function () use (&$isFirst, $sam): void {
        if ($isFirst) {
            $isFirst = false;
            Invite::factory()->for($sam, 'sender')->create(['email' => 'nora@example.com']);
        }
    });

    $this->post(route('people.store'), inviteDetails())
        ->assertSessionHasErrors(['email' => 'Someone in your family already uses that email address.']);

    expect(Person::query()->where('name', 'Nora')->exists())->toBeFalse();
    $this->assertDatabaseCount('invites', 1);
});

test('nobody can change their email address to one that was invited', function () {
    $sam = signInAs(Role::Adult);
    Invite::factory()->for($sam, 'sender')->create(['email' => 'nora@example.com']);

    $this->patch(route('profile.update'), ['name' => 'Sam', 'email' => 'Nora@example.com'])->assertSessionHasErrors('email');
});

test('nobody can take an email address at the moment it is invited', function () {
    $sam = signInAs(Role::Adult);
    $sam->user->update(['email' => 'sam@example.com']);
    $isFirst = true;

    // The invite is saved after the new address was checked, and just before it is written.
    DB::connection()->beforeStartingTransaction(function () use (&$isFirst, $sam): void {
        if ($isFirst) {
            $isFirst = false;
            Invite::factory()->for($sam, 'sender')->create(['email' => 'nora@example.com']);
        }
    });

    $this->patch(route('profile.update'), ['name' => 'Sam', 'email' => 'nora@example.com'])
        ->assertSessionHasErrors(['email' => 'Someone in your family already uses that email address.']);

    expect($sam->user->fresh()->email)->toBe('sam@example.com');
});

test('someone who joined before can be invited again', function () {
    $sam = signInAs(Role::Adult);
    $used = Invite::factory()->for($sam, 'sender')->used()->create();

    $again = Invite::factory()->for($sam, 'sender')->for($used->person)->create();

    expect($used->person->fresh()->invite->id)->toBe($again->id);
});

test('a child is not invited, even with an email address', function () {
    signInAs(Role::Adult);

    $this->post(route('people.store'), inviteDetails(['role' => 'child']))->assertSessionHasNoErrors();

    $this->assertDatabaseEmpty('invites');
});

test('a teenager can not invite anyone', function () {
    signInAs(Role::Teenager);

    $this->post(route('people.store'), inviteDetails())->assertForbidden();

    $this->assertDatabaseEmpty('invites');
});
