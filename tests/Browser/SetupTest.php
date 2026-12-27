<?php

use App\Models\User;

test('the first person sets up their account and lands in the app', function (string $visit) {
    $page = $visit('/')
        ->assertPathIs('/setup')
        ->assertSee('Step 1 of 3')
        ->assertNoAccessibilityIssues();

    expect($page->script("document.querySelectorAll('input[type=\"password\"]').length"))->toBe(1)
        ->and($page->script('document.documentElement.scrollWidth - document.documentElement.clientWidth'))->toBe(0);

    $page->fill('name', 'Sam')
        ->fill('email', 'sam@example.com')
        ->fill('password', '1234567')
        ->click('button[aria-label="Show password"]')
        ->assertAttribute('#password', 'type', 'text')
        ->click('button[aria-label="Hide password"]')
        ->assertAttribute('#password', 'type', 'password')
        ->click('Continue')
        ->assertSee('Use at least 8 characters.')
        ->assertValue('#name', 'Sam')
        ->fill('password', '12345678')
        ->click('Continue')
        ->assertPathIs('/today')
        ->assertNoJavaScriptErrors();

    expect(User::sole()->email)->toBe('sam@example.com');
})->with(['a phone' => 'visitOnPhone', 'a desktop' => 'visitOnDesktop']);

test('someone who claims too late is told how to get in', function () {
    $page = visitOnPhone('/setup')->assertSee('Step 1 of 3');

    User::factory()->create();

    $page->fill('name', 'Alex')
        ->fill('email', 'alex@example.com')
        ->fill('password', '12345678')
        ->click('Continue')
        ->assertPathIs('/login')
        ->assertSee('Someone has already set up Planner.')
        ->assertDontSee('Sign up')
        ->assertNoJavaScriptErrors();
});
