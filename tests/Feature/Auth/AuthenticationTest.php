<?php

use App\Models\User;
use Laravel\Fortify\Features;

test('login screen can be rendered', function () {
    User::factory()->create();

    $response = $this->get(route('login'));

    $response->assertOk();
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('today', absolute: false));
});

test('users with two factor enabled are redirected to two factor challenge', function () {
    $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());

    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]);

    $user = User::factory()->withTwoFactor()->create();

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('two-factor.login'));
    $response->assertSessionHas('login.id', $user->id);
    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('home'));

    $this->assertGuest();
});

test('a wrong email address and a wrong password give the same message', function (string $email, string $password) {
    User::factory()->create(['email' => 'sam@example.com']);

    $this->from(route('login'))
        ->post(route('login.store'), ['email' => $email, 'password' => $password])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors(['email' => 'That email and password don’t match.'])
        ->assertSessionDoesntHaveErrors('password');

    $this->assertGuest();
})->with([
    'a wrong password' => ['sam@example.com', 'wrong-password'],
    'an unknown email address' => ['nobody@example.com', 'password'],
]);

test('a missing email address and password are asked for', function () {
    User::factory()->create();

    $this->post(route('login.store'))->assertSessionHasErrors([
        'email' => 'Enter your email address.',
        'password' => 'Enter your password.',
    ]);
});

test('the fifth failure in a minute makes someone wait, and says for how long', function (string $email) {
    $this->freezeSecond();
    User::factory()->create(['email' => 'sam@example.com']);
    $signIn = fn (string $password) => $this->from(route('login'))
        ->post(route('login.store'), ['email' => $email, 'password' => $password]);

    foreach (range(1, 5) as $ignored) {
        $signIn('wrong-password')->assertSessionHasErrors(['email' => 'That email and password don’t match.']);
    }

    $this->travel(20)->seconds();

    // Even the right password has to wait.
    $signIn('password')
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors(['email' => 'Too many tries. Try again in 40 seconds.']);
    $this->assertGuest();
})->with(['an account' => 'sam@example.com', 'an unknown email address' => 'nobody@example.com']);

test('someone can sign in again once they have waited', function () {
    $user = User::factory()->create();
    $signIn = fn (string $password) => $this->post(route('login.store'), ['email' => $user->email, 'password' => $password]);

    foreach (range(1, 6) as $ignored) {
        $signIn('wrong-password');
    }

    $this->travel(61)->seconds();
    $signIn('password');

    $this->assertAuthenticatedAs($user);
});

test('signing in successfully is never slowed down', function () {
    $user = User::factory()->create();

    foreach (range(1, 7) as $ignored) {
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('today'));
        $this->post(route('logout'));
    }
});

test('someone who opens a page while signed out goes on to it after signing in', function () {
    $user = User::factory()->create();

    $this->get('/calendar?month=2026-12')->assertRedirect(route('login'));

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect('/calendar?month=2026-12');
});

test('nobody is sent on to a page the last person opened', function () {
    [$sam, $priya] = User::factory()->count(2)->create();

    $this->actingAs($sam)->post(route('logout'));
    $this->get('/family')->assertRedirect(route('login'));
    $this->post(route('login.store'), ['email' => $sam->email, 'password' => 'password'])->assertRedirect('/family');
    $this->post(route('logout'));

    $this->post(route('login.store'), ['email' => $priya->email, 'password' => 'password'])
        ->assertRedirect(route('today'));
});
