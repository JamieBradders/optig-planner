<?php

use App\Enums\PersonColour;
use App\Enums\Role;
use App\Models\Person;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Vite;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature', 'Browser');

// Browser tests use the built files, even while `npm run dev` is running. Run `npm run build` first.
pest()->beforeEach(fn () => Vite::useHotFile(storage_path('framework/testing/vite.hot')))->in('Browser');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

/** Sign in as someone in the family. */
function signInAs(Role $role, PersonColour $colour = PersonColour::Sky): Person
{
    $person = Person::factory()->for(User::factory())->create(['name' => 'Sam', 'role' => $role, 'colour' => $colour]);
    test()->actingAs($person->user);

    return $person;
}

/** Open a page on a phone with a touch screen, 390px wide. */
function visitOnPhone(string $url): mixed
{
    return visit($url)->on()->mobile()->resize(390, 844);
}

/** Open a page on a desktop, 1440px wide. */
function visitOnDesktop(string $url): mixed
{
    return visit($url)->resize(1440, 900);
}

/** A script that measures one side or dimension of the first element matching a selector. */
function measure(string $selector, string $dimension): string
{
    return "document.querySelector('{$selector}').getBoundingClientRect().{$dimension}";
}

/** A script that reads one of the first matching element's computed styles. */
function styleOf(string $selector, string $property): string
{
    return "getComputedStyle(document.querySelector('{$selector}')).{$property}";
}

/** Wait until everything that is sliding or fading has stopped. */
function waitForAnimations(mixed $page): void
{
    $page->script('Promise.all(document.getAnimations().map((animation) => animation.finished)).then(() => true)');
}
