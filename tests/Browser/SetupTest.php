<?php

use App\Enums\FirstDayOfWeek;
use App\Models\Family;
use App\Models\Person;
use App\Models\User;

test('the first person sets up their account and family, and lands in the app', function (string $visit) {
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
        ->assertPathIs('/setup/family')
        ->assertSee('Step 2 of 3')
        ->assertChecked('first_day_of_week', 'monday')
        ->assertNoAccessibilityIssues();

    expect(User::sole()->email)->toBe('sam@example.com')
        ->and($page->script('document.documentElement.scrollWidth - document.documentElement.clientWidth'))->toBe(0);

    $page->click('Continue')
        ->assertSee('Enter a name for your family.')
        ->fill('name', 'The Taylor family')
        ->select('timezone', 'Pacific/Chatham')
        ->assertDontSee('Taken from your browser')
        ->click('Saturday')
        ->click('Continue')
        ->assertPathIs('/today')
        ->assertNoJavaScriptErrors();

    expect(Family::current())
        ->name->toBe('The Taylor family')
        ->timezone->toBe('Pacific/Chatham')
        ->first_day_of_week->toBe(FirstDayOfWeek::Saturday);
})->with(['a phone' => 'visitOnPhone', 'a desktop' => 'visitOnDesktop']);

test('the time zone is taken from the browser', function (string $browser, string $saved, string $shown) {
    Family::factory()->unnamed()->create();
    $this->actingAs(Person::factory()->for(User::factory())->create()->user);

    $page = visit('/setup/family')->withTimezone($browser)
        ->assertValue('#timezone', $saved)
        ->assertSee('Taken from your browser')
        ->assertScript("document.querySelector('#timezone').selectedOptions[0].text", $shown);

    $page->fill('name', 'The Taylor family')
        ->click('Continue')
        ->assertPathIs('/today')
        ->assertNoJavaScriptErrors();

    expect(Family::current()->timezone)->toBe($saved);
})->with([
    'a city' => ['America/New_York', 'America/New_York', 'New York'],
    'a city browsers know by an older name' => ['Asia/Kolkata', 'Asia/Kolkata', 'Kolkata'],
]);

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
