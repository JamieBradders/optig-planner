<?php

use App\Enums\PersonColour;
use App\Enums\Role;
use App\Models\Person;
use App\Models\User;
use Database\Seeders\TaylorFamilySeeder;

beforeEach(fn () => $this->seed(TaylorFamilySeeder::class));

/** Sign in as one of the Taylor family. */
function signInAsTaylor(string $name): void
{
    test()->actingAs(User::query()->where('name', $name)->sole());
}

/** A script that lists the initials someone can see in an area, in order. */
function shownInitials(string $area): string
{
    return "Array.from(document.querySelectorAll('{$area} [data-slot=\"avatar\"]')).filter((avatar) => avatar.checkVisibility()).map((avatar) => avatar.textContent).join()";
}

test('an adult adds a child, who gets the next free colour', function (string $visit) {
    signInAsTaylor('Sam');

    $page = $visit('/family')
        ->assertScript(shownInitials('main'), 'S,P,N,T')
        ->assertNoAccessibilityIssues()
        ->click('main > header button:has-text("Add person")')
        ->assertSee('Add a person')
        ->click('input[name="role"][value="child"]')
        ->assertScript("document.querySelector('input[name=\"colour\"]:checked').value", 'indigo')
        ->assertScript("Array.from(document.querySelectorAll('input[name=\"colour\"]:disabled')).map((input) => input.getAttribute('aria-label')).join()", 'Sky, used by Sam,Purple, used by Nora,Pink, used by Priya,Orange, used by Theo')
        ->assertScript("document.querySelectorAll('input[name=\"colour\"]').length", 16);
    waitForAnimations($page);

    $page->assertNoAccessibilityIssues()
        ->click('[role="dialog"] button[type="submit"]')
        ->assertSee('Enter a name.')
        ->fill('#person-name', 'Tilly')
        ->click('input[aria-label="Deep red"]')
        ->fill('#person-birthday', '2021-02-03')
        ->click('[role="dialog"] button[type="submit"]')
        ->assertNotPresent('[role="dialog"]')
        // Theo and Tilly share a letter now, so both show two.
        ->assertScript(shownInitials('main'), 'S,P,N,Th,Ti')
        ->assertNoJavaScriptErrors();

    expect(Person::query()->where('name', 'Tilly')->sole())
        ->role->toBe(Role::Child)
        ->colour->toBe(PersonColour::RedDeep)
        ->birthday->toDateString()->toBe('2021-02-03')
        ->and($page->script('document.documentElement.scrollWidth - document.documentElement.clientWidth'))->toBe(0);

    // The form starts afresh, with the next free colour.
    $page->click('main > header button:has-text("Add person")')
        ->assertValue('#person-name', '')
        ->assertScript("document.querySelector('input[name=\"colour\"]:checked').value", 'indigo');
})->with(['a phone' => 'visitOnPhone', 'a desktop' => 'visitOnDesktop']);

test('a colour that is taken while the form is open is explained, and another is suggested', function () {
    signInAsTaylor('Sam');

    $page = visitOnDesktop('/family')
        ->click('main > header button:has-text("Add person")')
        ->click('input[name="role"][value="child"]')
        ->fill('#person-name', 'Tilly');

    Person::factory()->create(['name' => 'Alex', 'colour' => PersonColour::Indigo]);

    $page->click('[role="dialog"] button[type="submit"]')
        ->assertSee('That colour has just been taken. Choose another.')
        ->assertValue('#person-name', 'Tilly')
        ->assertScript("document.querySelector('input[name=\"colour\"]:checked').value", 'red')
        ->click('[role="dialog"] button[type="submit"]')
        ->assertNotPresent('[role="dialog"]')
        ->assertNoJavaScriptErrors();

    expect(Person::query()->where('name', 'Tilly')->sole()->colour)->toBe(PersonColour::Red);
});

test('a birthday that is only half typed is not lost without a word', function () {
    signInAsTaylor('Sam');

    visitOnDesktop('/family')
        ->click('main > header button:has-text("Add person")')
        ->click('input[name="role"][value="child"]')
        ->fill('#person-name', 'Tilly')
        ->keys('#person-birthday', ['1', '2'])
        ->click('[role="dialog"] button[type="submit"]')
        ->assertSee('Enter a real date.')
        ->fill('#person-birthday', '2021-02-03')
        ->click('[role="dialog"] button[type="submit"]')
        ->assertNotPresent('[role="dialog"]')
        ->assertNoJavaScriptErrors();

    expect(Person::query()->where('name', 'Tilly')->sole()->birthday->toDateString())->toBe('2021-02-03');
});

test('a full family is told so before filling anything in', function () {
    foreach (PersonColour::cases() as $colour) {
        if (Person::query()->where('colour', $colour)->doesntExist()) {
            Person::factory()->create(['colour' => $colour]);
        }
    }
    signInAsTaylor('Sam');

    visitOnPhone('/family')
        ->click('main > header button:has-text("Add person")')
        ->assertSee('Your family already has 16 people, which is the most Planner can hold.')
        ->assertNoJavaScriptErrors();
});

test('the sidebar lists the family, and adds to it from any page', function () {
    signInAsTaylor('Sam');

    visitOnDesktop('/today')
        ->assertScript(shownInitials('nav[aria-label="Main"]'), 'S,P,N,T')
        ->click('button[aria-label="Add a family member"]')
        ->click('input[name="role"][value="child"]')
        ->fill('#person-name', 'Ada')
        ->click('[role="dialog"] button[type="submit"]')
        ->assertNotPresent('[role="dialog"]')
        ->assertPathIs('/today')
        ->assertScript(shownInitials('nav[aria-label="Main"]'), 'S,P,N,T,A')
        ->assertNoAccessibilityIssues()
        ->assertNoJavaScriptErrors();
});

test('the plus is in the middle of its button', function (string $visit, string $button) {
    signInAsTaylor('Sam');

    $page = $visit('/family')->assertVisible($button);
    $middle = fn (string $selector): float => $page->script(measure($selector, 'left')) + $page->script(measure($selector, 'width')) / 2;

    expect($middle("{$button} svg"))->toEqualWithDelta($middle($button), 0.5);
})->with([
    'a phone' => ['visitOnPhone', 'main > header button:last-child'],
    'the sidebar' => ['visitOnDesktop', 'button[aria-label="Add a family member"]'],
]);

test('a teenager sees everyone but can not add to the family', function (string $visit) {
    signInAsTaylor('Nora');

    $visit('/family')
        ->assertScript(shownInitials('main'), 'S,P,N,T')
        ->assertNotPresent('main > header button:has-text("Add person")')
        ->assertNotPresent('button[aria-label="Add a family member"]')
        ->assertNoJavaScriptErrors();
})->with(['a phone' => 'visitOnPhone', 'a desktop' => 'visitOnDesktop']);

test('birthdays follow the browser\'s language', function (string $locale, string $birthday) {
    signInAsTaylor('Sam');

    visit('/family')->withLocale($locale)->resize(1440, 900)
        ->assertSeeIn('table > tbody > tr:last-child', $birthday)
        ->assertNoJavaScriptErrors();
})->with(['British' => ['en-GB', '8 January'], 'American' => ['en-US', 'January 8']]);
