<?php

use App\Enums\PersonColour;
use App\Enums\Role;
use App\Models\Family;
use App\Models\Person;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/** Sign in as someone in the family. */
function signInAs(Role $role, PersonColour $colour = PersonColour::Sky): Person
{
    $person = Person::factory()->for(User::factory())->create(['name' => 'Sam', 'role' => $role, 'colour' => $colour]);
    test()->actingAs($person->user);

    return $person;
}

/**
 * What an adult fills in to add a child.
 *
 * @param  array<string, string|null>  $details
 * @return array<string, string|null>
 */
function childDetails(array $details = []): array
{
    return ['name' => 'Theo', 'role' => 'child', 'colour' => 'orange', 'birthday' => '2019-01-08', ...$details];
}

test('an adult adds a child, who has no account', function () {
    signInAs(Role::Adult);

    $this->from('/calendar')->post(route('people.store'), childDetails())
        ->assertSessionHasNoErrors()
        ->assertRedirect('/calendar');

    expect(Person::query()->where('name', 'Theo')->sole())
        ->role->toBe(Role::Child)
        ->colour->toBe(PersonColour::Orange)
        ->birthday->toDateString()->toBe('2019-01-08')
        ->user_id->toBeNull();
    $this->assertDatabaseCount('users', 1);
});

test('a birthday is optional', function () {
    signInAs(Role::Adult);

    $this->post(route('people.store'), childDetails(['birthday' => '']))->assertSessionHasNoErrors();

    expect(Person::query()->where('name', 'Theo')->sole()->birthday)->toBeNull();
});

test('details that are missing or wrong are explained', function (array $details, string $field, string $message) {
    signInAs(Role::Adult);

    $this->post(route('people.store'), childDetails($details))->assertSessionHasErrors([$field => $message]);

    $this->assertDatabaseCount('people', 1);
})->with([
    'no name' => [['name' => ' '], 'name', 'Enter a name.'],
    'a name too long to save' => [['name' => str_repeat('a', 256)], 'name', 'Use a shorter name.'],
    'no colour' => [['colour' => null], 'colour', 'Choose a colour.'],
    'the whole family\'s colour' => [['colour' => 'family'], 'colour', 'Choose a colour.'],
    'a colour someone has' => [['colour' => 'sky'], 'colour', 'That colour has just been taken. Choose another.'],
    'a birthday that is not a date' => [['birthday' => '2019-02-30'], 'birthday', 'Enter a real date.'],
    'a year still being typed' => [['birthday' => '0019-01-08'], 'birthday', 'Check the year.'],
    'an adult, who needs an invite' => [['role' => 'adult'], 'role', 'Only a child can be added without an invite.'],
    'a teenager, who needs an invite' => [['role' => 'teenager'], 'role', 'Only a child can be added without an invite.'],
]);

test('a birthday can be today where the family lives, but not later', function () {
    signInAs(Role::Adult);
    Family::current()->update(['timezone' => 'Pacific/Auckland']);
    $this->travelTo('2026-12-28 13:00:00 UTC');

    $this->post(route('people.store'), childDetails(['birthday' => '2026-12-30']))
        ->assertSessionHasErrors(['birthday' => 'Choose a date that isn’t in the future.']);
    $this->post(route('people.store'), childDetails(['birthday' => '2026-12-29']))
        ->assertSessionHasNoErrors();
});

test('two people added at the same moment can not share a colour', function () {
    signInAs(Role::Adult);
    $isFirst = true;

    // Someone else's child is saved after this one was checked, and just before it is written.
    DB::connection()->beforeExecuting(function (string $query) use (&$isFirst): void {
        if ($isFirst && str_starts_with($query, 'insert into "people"')) {
            $isFirst = false;
            Person::factory()->create(['name' => 'Nora', 'colour' => PersonColour::Orange]);
        }
    });

    $this->post(route('people.store'), childDetails())
        ->assertSessionHasErrors(['colour' => 'That colour has just been taken. Choose another.']);

    expect(Person::query()->where('colour', PersonColour::Orange)->pluck('name')->all())->toBe(['Nora']);
});

test('a sixteenth person fits, and a seventeenth is refused', function () {
    signInAs(Role::Adult, PersonColour::Sky);

    foreach (array_slice(PersonColour::cases(), 1, 14) as $colour) {
        Person::factory()->create(['colour' => $colour]);
    }

    $this->post(route('people.store'), childDetails(['colour' => 'brown-deep']))->assertSessionHasNoErrors();

    $this->post(route('people.store'), childDetails(['colour' => null]))
        ->assertSessionHasErrors(['colour' => 'Your family already has 16 people, which is the most Planner can hold.']);
    $this->assertDatabaseCount('people', 16);
});

test('a teenager can not add anyone', function () {
    signInAs(Role::Teenager);

    $this->post(route('people.store'), childDetails())->assertForbidden();

    $this->assertDatabaseCount('people', 1);
});

test('only an adult can change the family or its people', function (?Role $role, bool $isAllowed) {
    $user = User::factory()->create();

    if ($role !== null) {
        Person::factory()->for($user)->create(['role' => $role]);
    }

    expect($user->can('create', Person::class))->toBe($isAllowed)
        ->and($user->can('update', Family::class))->toBe($isAllowed);
})->with([
    'an adult' => [Role::Adult, true],
    'a teenager' => [Role::Teenager, false],
    'a child' => [Role::Child, false],
    'an account without a person' => [null, false],
]);

test('a visitor can not add anyone', function () {
    User::factory()->create();

    $this->post(route('people.store'), childDetails())->assertRedirect(route('login'));

    $this->assertDatabaseEmpty('people');
});
