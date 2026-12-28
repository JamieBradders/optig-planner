<?php

use App\Enums\PersonColour;
use App\Enums\Role;
use App\Models\Invite;
use App\Models\Person;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->travelTo('2026-12-23 14:40:00');
    $this->sam = Person::factory()->for(User::factory()->state(['email' => 'sam@example.com']))->create(['name' => 'Sam', 'colour' => PersonColour::Sky]);
    $this->nora = Person::factory()->create(['name' => 'Nora', 'role' => Role::Teenager, 'colour' => PersonColour::Purple]);
    $this->invite = Invite::factory()->for($this->sam, 'sender')->for($this->nora)->create(['email' => 'nora@example.com']);
});

/**
 * Join with an invite's link.
 *
 * @param  array<string, string>  $details
 */
function joinWith(string $link, array $details = []): TestResponse
{
    return test()->post($link, ['name' => 'Nora', 'password' => '12345678', ...$details]);
}

/** Check that a link leads to the "doesn't work any more" page, whether it is opened or submitted. */
function assertDoesNotWork(string $link): void
{
    $people = Person::query()->get()->toArray();
    $accounts = User::query()->count();

    foreach ([test()->get($link), joinWith($link), joinWith($link, ['password' => ''])] as $response) {
        $response->assertGone()->assertInertia(fn (Assert $page) => $page
            ->component('invite/expired')
            ->missing('email')
            ->missing('person'));
    }

    expect(Person::query()->get()->toArray())->toBe($people)
        ->and(User::query()->count())->toBe($accounts);
}

test('the link shows the family, who sent it and the email address, and nobody else', function () {
    Person::factory()->create(['name' => 'Theo', 'role' => Role::Child, 'colour' => PersonColour::Orange]);

    $this->get($this->invite->url())->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('invite/join')
        ->where('family', 'The Taylor family')
        ->where('sender', ['id' => $this->sam->id, 'name' => 'Sam', 'colour' => 'sky'])
        ->where('person', ['id' => $this->nora->id, 'name' => 'Nora', 'colour' => 'purple', 'role' => 'teenager'])
        ->where('email', 'nora@example.com')
        ->where('people', []));
});

test('accepting creates the account of the same person and signs them in', function () {
    joinWith($this->invite->url(), ['name' => 'Eleanor', 'email' => 'someone-else@example.com'])->assertRedirect(route('today'));

    $user = User::query()->where('email', 'nora@example.com')->sole();
    $this->assertAuthenticatedAs($user);
    expect($user->name)->toBe('Eleanor')
        ->and($user->person->id)->toBe($this->nora->id)
        ->and($user->person)->name->toBe('Eleanor')->role->toBe(Role::Teenager)->colour->toBe(PersonColour::Purple);
    $this->assertDatabaseCount('people', 2);

    $this->get(route('family'))->assertInertia(fn (Assert $page) => $page
        ->where('details.1.email', 'nora@example.com')
        ->where('details.1.invite', null));

    // They can come back with the password they chose.
    $this->post(route('logout'));
    $this->post(route('login.store'), ['email' => 'nora@example.com', 'password' => '12345678'])->assertRedirect(route('today'));
});

test('someone who joins stays signed in', function () {
    joinWith($this->invite->url())->assertCookie(Auth::guard()->getRecallerName());
});

test('details that are missing or wrong are explained', function (array $details, string $field, string $message) {
    joinWith($this->invite->url(), $details)->assertSessionHasErrors([$field => $message]);

    $this->assertGuest();
    $this->get($this->invite->url())->assertInertia(fn (Assert $page) => $page->component('invite/join'));
})->with([
    'no name' => [['name' => ' '], 'name', 'Enter your name.'],
    'no password' => [['password' => ''], 'password', 'Choose a password.'],
    'a short password' => [['password' => '1234567'], 'password', 'Use at least 8 characters.'],
]);

test('an invite works until the end of its 7 days', function () {
    $this->travel(7 * 24 * 60 * 60 - 1)->seconds();
    $this->get($this->invite->url())->assertOk();

    $this->travel(1)->seconds();
    assertDoesNotWork($this->invite->url());
});

test('an invite works once', function () {
    joinWith($this->invite->url());
    $this->post(route('logout'));

    assertDoesNotWork($this->invite->url());
});

test('a link that was replaced does not work, and the new one does', function () {
    $oldLink = $this->invite->url();
    $this->actingAs($this->sam->user)->post(route('people.invite.renew', $this->nora));
    $this->post(route('logout'));

    assertDoesNotWork($oldLink);
    joinWith($this->invite->fresh()->url())->assertRedirect(route('today'));
});

test('a made up link does not work', function () {
    assertDoesNotWork(url('/invite/made-up'));
});

test('someone signed in is told so, and nothing changes', function () {
    $this->actingAs($this->sam->user);

    $this->get($this->invite->url())->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('invite/signed-in')
        ->where('invited', 'Nora')
        ->where('signedInAs', 'Sam')
        ->missing('email'));

    joinWith($this->invite->url())->assertRedirect($this->invite->url());

    $this->assertAuthenticatedAs($this->sam->user);
    $this->assertDatabaseCount('users', 1);
    expect($this->invite->fresh()->used_at)->toBeNull()
        ->and($this->nora->fresh()->user_id)->toBeNull();
});
