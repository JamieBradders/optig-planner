<?php

use App\Enums\PersonColour;
use App\Enums\Role;
use App\Models\Person;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

/**
 * What the first person fills in.
 *
 * @param  array<string, string>  $details
 * @return array<string, string>
 */
function claimDetails(array $details = []): array
{
    return [
        'name' => 'Sam',
        'email' => 'sam@example.com',
        'password' => '12345678',
        ...$details,
    ];
}

test('every address leads to setup while no account exists', function (string $method, string $address) {
    $this->call($method, $address)->assertRedirect(route('setup'));
})->with([
    'the front page' => ['GET', '/'],
    'a page' => ['GET', '/today'],
    'sign in' => ['GET', '/login'],
    'signing in' => ['POST', '/login'],
    'a forgotten password' => ['GET', '/forgot-password'],
    'settings' => ['GET', '/settings/profile'],
    'the shared controls' => ['GET', '/look'],
    'an address that does not exist' => ['GET', '/nowhere/at/all'],
    'registering' => ['POST', '/register'],
]);

test('setup opens while no account exists', function () {
    $this->get('/setup')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('setup/account'));
});

test('the health check answers before setup', function () {
    $this->get('/up')->assertOk();
});

test('the first person creates the family, an adult and their account, and is signed in', function () {
    $this->post('/setup', claimDetails(['name' => 'Sam', 'email' => 'Sam@Example.com']))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('setup.family'));

    $account = User::sole();
    $person = Person::sole();

    $this->assertAuthenticatedAs($account);
    $this->assertDatabaseCount('families', 1);

    expect($account->email)->toBe('sam@example.com')
        ->and(Hash::check('12345678', $account->password))->toBeTrue()
        ->and($person->name)->toBe('Sam')
        ->and($person->role)->toBe(Role::Adult)
        ->and($person->colour)->toBe(PersonColour::Sky)
        ->and($person->user->is($account))->toBeTrue();
});

test('setup says what to fix', function (array $details, string $field, string $message) {
    $this->from('/setup')
        ->post('/setup', claimDetails($details))
        ->assertRedirect('/setup')
        ->assertSessionHasErrors([$field => $message]);

    $this->assertGuest();
    $this->assertDatabaseEmpty('users');
    $this->assertDatabaseEmpty('people');
    $this->assertDatabaseEmpty('families');
})->with([
    'no name' => [['name' => ' '], 'name', 'Enter your name.'],
    'no email address' => [['email' => ''], 'email', 'Enter your email address.'],
    'half an email address' => [['email' => 'sam@'], 'email', 'Enter an email address, such as sam@example.com.'],
    'no password' => [['password' => ''], 'password', 'Choose a password.'],
    'a password of 7 characters' => [['password' => '1234567'], 'password', 'Use at least 8 characters.'],
]);

test('a real server asks for no more than 8 characters', function () {
    app()->detectEnvironment(fn () => 'production');
    Http::preventStrayRequests();

    $this->withHeader('Sec-Fetch-Site', 'same-origin')
        ->post('/setup', claimDetails(['password' => '12345678']))
        ->assertSessionHasNoErrors();

    $this->assertAuthenticated();
});

test('the first person stays signed in after setup', function () {
    $this->post(route('setup.store'), claimDetails())
        ->assertCookie(Auth::guard('web')->getRecallerName());
});
