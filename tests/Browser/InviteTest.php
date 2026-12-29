<?php

use App\Models\Invite;
use App\Models\Person;
use App\Models\User;
use Database\Seeders\TaylorFamilySeeder;

beforeEach(function () {
    $this->travelTo('2026-12-23 14:40:00');
    $this->seed(TaylorFamilySeeder::class);
    $this->sam = Person::query()->where('name', 'Sam')->sole();

    // Nora hasn't joined yet, as in the design.
    $this->nora = Person::query()->where('name', 'Nora')->sole();
    $this->nora->user->delete();
    $this->invite = Invite::factory()->for($this->sam, 'sender')->for($this->nora->fresh())->create(['email' => 'nora@example.com']);
});

/** A script that remembers what is copied, because tests can't read the clipboard. */
function rememberCopies(mixed $page): void
{
    $page->script('() => { navigator.clipboard.writeText = async (text) => { window.copied = text; }; }');
}

test('an invited person joins with their link', function (string $visit) {
    $page = $visit($this->invite->url())
        ->assertSeeIn('main > * h1', 'Join your family')
        ->assertSee('Sam invited you to Planner. You’ll be able to add events, use every list and tick off your chores.')
        ->assertSee('nora@example.com')
        ->assertValue('#name', 'Nora')
        ->assertNoAccessibilityIssues();

    expect($page->script('document.documentElement.scrollWidth - document.documentElement.clientWidth'))->toBe(0);

    $page->click('button[type="submit"]')
        ->assertSee('Choose a password.')
        ->fill('name', 'Eleanor')
        ->fill('password', '12345678')
        ->click('button[type="submit"]')
        ->assertPathIs('/today')
        ->navigate('/family')
        ->assertSee('Eleanor')
        ->assertNoJavaScriptErrors();

    $this->assertAuthenticatedAs(User::query()->where('email', 'nora@example.com')->sole());

    // The link has been used, so it only leads to signing in.
    $page->navigate($this->invite->url())
        ->assertSeeIn('main > * h1', 'This invite doesn’t work any more')
        ->assertNoAccessibilityIssues();
})->with(['a phone' => 'visitOnPhone', 'a desktop' => 'visitOnDesktop']);

test('someone whose link stops working while they fill it in is told so', function () {
    $page = visitOnPhone($this->invite->url())->fill('password', '12345678');

    $this->invite->forceFill(['used_at' => now()])->save();

    $page->click('button[type="submit"]')
        ->assertSeeIn('main > * h1', 'This invite doesn’t work any more')
        ->click('Already joined? Sign in')
        ->assertPathIs('/login')
        ->assertNoJavaScriptErrors();
});

test('someone signed in as another person signs out and comes back to the invite', function () {
    $this->actingAs($this->sam->user);

    visitOnPhone($this->invite->url())
        ->assertSeeIn('main > * h1', 'You’re already signed in')
        ->assertSee('This invite is for Nora, but you’re signed in as Sam.')
        ->assertNoAccessibilityIssues()
        ->click('Sign out')
        ->assertSeeIn('main > * h1', 'Join your family')
        ->assertNoJavaScriptErrors();

    $this->assertGuest();
});

test('an adult invites someone and copies their link', function (string $visit) {
    $this->actingAs($this->sam->user);

    $page = $visit('/family');
    rememberCopies($page);
    $page->click('main > header button:has-text("Add person")')
        ->fill('#person-name', 'Alex')
        ->click('[role="dialog"] button[type="submit"]')
        ->assertSee('Enter their email address.')
        ->fill('#person-email', 'alex@example.com')
        ->click('[role="dialog"] button[type="submit"]')
        ->assertNotPresent('[role="dialog"]')
        ->assertSee('Alex is invited. We’ve emailed them their link.');
    $page->click('[data-sonner-toast] button[data-action]')
        ->assertSee('Invite link copied.')
        ->assertNoJavaScriptErrors();

    expect($page->script('window.copied'))->toBe(Person::query()->where('name', 'Alex')->sole()->invite->url());
})->with(['a phone' => 'visitOnPhone', 'a desktop' => 'visitOnDesktop']);

test('the offer to copy a link is easy to tap on a phone, and leaves the tabs uncovered', function () {
    $this->actingAs($this->sam->user);

    $page = visitOnPhone('/family')
        ->click('main ul button[aria-label="Actions for Nora"]')
        ->click('Send invite again')
        ->assertSee('The invite for Nora is renewed.');
    waitForAnimations($page);

    expect($page->script(measure('[data-sonner-toast]', 'bottom')))->toBeLessThanOrEqual($page->script(measure('nav[aria-label="Main"]', 'top')))
        ->and($page->script(measure('[data-sonner-toast] button[data-action]', 'height')))->toBeGreaterThanOrEqual(44);
});

test('an adult copies and renews the link of someone who has not joined', function (string $visit, string $area) {
    $this->actingAs($this->sam->user);
    $menu = "{$area} button[aria-label=\"Actions for Nora\"]";
    $oldLink = $this->invite->url();

    $page = $visit('/family');
    rememberCopies($page);
    $page->assertSeeIn($area, 'Invited, expires December 30') // The tests' browser is American.
        ->assertScript("getComputedStyle(document.querySelector('{$area} [data-colour=\"purple\"]')).borderStyle", 'dashed')
        ->assertScript("document.querySelectorAll('{$area} button[aria-label^=\"Actions for\"]').length", 1)
        ->click($menu)
        ->click('Copy invite link')
        ->assertSee('Invite link copied.');
    expect($page->script('window.copied'))->toBe($oldLink);

    $page->click($menu)
        ->click('Send invite again')
        ->assertSee('The invite for Nora is renewed.')
        ->assertScript("document.querySelectorAll('[data-sonner-toast] button[data-action]').length", 1)
        ->click($menu)
        ->click('Copy invite link')
        ->assertNotPresent('[role="menu"]');
    // The earlier message is hard to read while it fades behind the new one.
    waitForAnimations($page);
    $page->assertNoAccessibilityIssues()
        ->assertNoJavaScriptErrors();

    expect($page->script('window.copied'))->not->toBe($oldLink)->toBe($this->invite->fresh()->url());
})->with(['a phone' => ['visitOnPhone', 'main ul[aria-label]'], 'a desktop' => ['visitOnDesktop', 'main table[aria-label]']]);

test('a link can be copied without HTTPS', function () {
    $this->actingAs($this->sam->user);

    $page = visitOnPhone('/family');
    $page->script('() => {
        Object.defineProperty(window, "isSecureContext", { value: false });
        document.execCommand = (command) => { window.copied = command + " " + document.activeElement.value; return true; };
    }');
    $page->click('main ul button[aria-label="Actions for Nora"]')
        ->click('Copy invite link')
        ->assertSee('Invite link copied.')
        ->assertNoJavaScriptErrors();

    expect($page->script('window.copied'))->toBe('copy '.$this->invite->url());
});
