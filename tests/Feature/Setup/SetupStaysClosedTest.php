<?php

use App\Http\Requests\ClaimInstallationRequest;
use App\Models\Family;
use App\Models\User;

const ALREADY_CLAIMED = 'Someone has already set up Planner. Sign in, or ask an adult for an invite.';

const STRANGER = ['name' => 'Alex', 'email' => 'alex@example.com', 'password' => '12345678', 'password_confirmation' => '12345678'];

test('setup cannot be reopened by a visitor', function () {
    User::factory()->create();

    $this->followingRedirects()
        ->get('/setup')
        ->assertInertia(fn ($page) => $page->component('auth/login')->where('status', ALREADY_CLAIMED));
});

test('setup cannot be reopened by someone signed in', function () {
    $this->actingAs(User::factory()->create())
        ->get('/setup')
        ->assertRedirect(route('today'));
});

test('a second account cannot be created through setup', function (array $details) {
    $first = User::factory()->create(['email' => 'sam@example.com']);

    $this->from('/setup')
        ->post('/setup', $details)
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('login'))
        ->assertSessionHas('status', ALREADY_CLAIMED);

    $this->assertGuest();
    expect(User::sole()->is($first))->toBeTrue();
    $this->assertDatabaseEmpty('people');
})->with([
    'someone else' => [STRANGER],
    'an address that is taken, without saying so' => [['email' => 'sam@example.com'] + STRANGER],
    'nothing filled in' => [[]],
]);

test('losing by a moment with the same email address does not reveal that it is taken', function () {
    // Someone else finishes after this request was let in, and before what it sent is checked.
    app()->resolving(ClaimInstallationRequest::class, function () {
        Family::factory()->create();
        User::factory()->create(['email' => STRANGER['email']]);
    });

    $this->from('/setup')
        ->post('/setup', STRANGER)
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('login'))
        ->assertSessionHas('status', ALREADY_CLAIMED);

    $this->assertGuest();
    $this->assertDatabaseCount('users', 1);
});

test('someone signed in cannot create another account through setup', function () {
    $this->actingAs(User::factory()->create())
        ->post('/setup', STRANGER)
        ->assertRedirect(route('today'));

    $this->assertDatabaseCount('users', 1);
});

test('setup stays closed when no account is left', function () {
    Family::factory()->create();

    $this->get('/setup')->assertRedirect(route('login'));
    $this->post('/setup', STRANGER)->assertRedirect(route('login'));

    $this->assertDatabaseEmpty('users');
});

test('the starter kit\'s registration and email verification are gone', function (string $method, string $address) {
    $this->actingAs(User::factory()->create())
        ->call($method, $address, STRANGER)
        ->assertNotFound();

    $this->assertDatabaseCount('users', 1);
})->with([
    ['GET', '/register'],
    ['POST', '/register'],
    ['GET', '/email/verify'],
    ['GET', '/email/verify/1/abc'],
    ['POST', '/email/verification-notification'],
]);
