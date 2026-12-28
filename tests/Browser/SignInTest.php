<?php

use App\Models\Invite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

test('someone signs in, goes on to the page they opened, and signs out', function (string $visit, array $signOut) {
    User::factory()->create(['email' => 'sam@example.com']);

    $page = $visit('/family')
        ->assertPathIs('/login')
        ->assertSeeIn('main > * h1', 'Sign in')
        ->assertSee('New here? Ask an adult in your family for an invite.')
        ->assertDontSee('Sign up')
        ->assertNoAccessibilityIssues();

    expect($page->script('document.documentElement.scrollWidth - document.documentElement.clientWidth'))->toBe(0);

    $page->fill('email', 'sam@example.com')
        ->fill('password', 'wrong-password')
        ->click('button[type="submit"]')
        ->assertSeeIn('[role="alert"]', 'That email and password don’t match.')
        ->assertValue('#email', 'sam@example.com')
        ->assertValue('#password', '')
        ->assertNoAccessibilityIssues()
        ->fill('password', 'password')
        ->click('button[type="submit"]')
        ->assertPathIs('/family');

    foreach ($signOut as $control) {
        $page->click($control);
    }

    $page->assertPathIs('/login')
        ->assertNoJavaScriptErrors();

    $this->assertGuest();
})->with([
    'a phone' => ['visitOnPhone', ['main > div button:has-text("Sign out")']],
    'a desktop' => ['visitOnDesktop', ['@sidebar-menu-button', '@logout-button']],
]);

test('someone who keeps getting it wrong is told when to try again', function () {
    User::factory()->create(['email' => 'sam@example.com']);

    foreach (range(1, 5) as $ignored) {
        $this->post(route('login.store'), ['email' => 'sam@example.com', 'password' => 'wrong-password']);
    }

    visitOnPhone('/login')
        ->fill('email', 'sam@example.com')
        ->fill('password', 'password')
        ->click('button[type="submit"]')
        ->assertSeeIn('[role="alert"]', 'Too many tries. Try again in')
        ->assertPathIs('/login')
        ->assertNoJavaScriptErrors();
});

test('someone stays signed in until they sign out', function () {
    User::factory()->create(['email' => 'sam@example.com']);

    $page = visitOnPhone('/login')
        ->fill('email', 'sam@example.com')
        ->fill('password', 'password')
        ->click('button[type="submit"]')
        ->assertPathIs('/today');

    // Long after the session has ended. The test's server also holds it in memory, so that is cleared too.
    $this->travel(30)->days();
    Auth::forgetGuards();
    Session::flush();

    $page->navigate('/family')
        ->assertPathIs('/family')
        ->click('main > div button:has-text("Sign out")')
        ->assertPathIs('/login')
        ->navigate('/family')
        ->assertPathIs('/login')
        ->assertNoJavaScriptErrors();
});

/**
 * What a page before signing in looks like: its title, the column it is in, and whether that is a card.
 *
 * @return array<string, mixed>
 */
function lookOf(mixed $page): array
{
    return [
        'title' => [$page->script(styleOf('h1', 'fontSize')), $page->script(styleOf('h1', 'fontWeight')), $page->script(styleOf('h1', 'textAlign'))],
        'column' => $page->script("(({ left, right, width }) => ({ width, isCentred: Math.abs(left - (innerWidth - right)) < 1 }))(document.querySelector('main').getBoundingClientRect())"),
        'card' => $page->script(styleOf('main', 'boxShadow')),
    ];
}

test('every page before signing in has the same centred look', function (string $visit) {
    // Every address leads to setup until there is an account.
    $setup = lookOf($visit('/setup')->assertSee('Set up Planner'));
    User::factory()->create();

    $looks = [
        $setup,
        lookOf($visit('/forgot-password')->assertSee('Forgot password')),
        lookOf($visit('/login')->assertSee('Forgot your password?')),
        lookOf($visit(Invite::factory()->create()->url())->assertSee('Choose a password')),
        lookOf($visit(route('invite', 'made-up'))->assertSee('This invite doesn’t work any more')),
    ];

    expect(array_values(array_unique($looks, SORT_REGULAR)))->toEqual([[
        'title' => ['20px', '500', 'center'],
        'column' => ['width' => $visit === 'visitOnPhone' ? 342 : 384, 'isCentred' => true],
        'card' => 'none',
    ]]);
})->with(['a phone' => 'visitOnPhone', 'a desktop' => 'visitOnDesktop']);
