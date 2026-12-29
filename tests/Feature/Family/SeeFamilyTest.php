<?php

use App\Enums\PersonColour;
use App\Enums\Role;
use App\Models\Person;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Inertia\Testing\AssertableInertia as Assert;

test('everyone who signs in sees the family, and only an adult can add to it', function (Role $role, bool $canAddPeople) {
    $sam = Person::factory()->for(User::factory()->state(['email' => 'sam@example.com']))
        ->create(['name' => 'Sam', 'role' => $role, 'colour' => PersonColour::Sky, 'birthday' => '1984-05-14']);
    $theo = Person::factory()->create(['name' => 'Theo', 'role' => Role::Child, 'colour' => PersonColour::Orange]);

    $this->actingAs($sam->user)->get(route('family'))->assertInertia(fn (Assert $page) => $page
        ->component('family')
        ->where('auth.personId', $sam->id)
        ->where('auth.canAddPeople', $canAddPeople)
        ->where('details', [
            ['id' => $sam->id, 'name' => 'Sam', 'colour' => 'sky', 'role' => $role->value, 'email' => 'sam@example.com', 'birthday' => '1984-05-14', 'invite' => null],
            ['id' => $theo->id, 'name' => 'Theo', 'colour' => 'orange', 'role' => 'child', 'email' => null, 'birthday' => null, 'invite' => null],
        ]));
})->with([
    'an adult' => [Role::Adult, true],
    'a teenager' => [Role::Teenager, false],
]);

test('other pages know everyone\'s name and colour, but not their email address or birthday', function () {
    $sam = Person::factory()->for(User::factory())->create(['name' => 'Sam', 'colour' => PersonColour::Sky]);

    $this->actingAs($sam->user)->get(route('today'))->assertInertia(fn (Assert $page) => $page
        ->where('people', [['id' => $sam->id, 'name' => 'Sam', 'colour' => 'sky', 'isInvited' => false]]));
});

test('a visitor is not told who is in the family', function () {
    Person::factory()->for(User::factory())->create();

    $this->get(route('login'))->assertInertia(fn (Assert $page) => $page
        ->where('people', [])
        ->where('auth.canAddPeople', false));
});

test('the development data is the Taylor family from the design', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Person::query()->with('user')->orderBy('id')->get()->map(fn (Person $person) => [
        $person->name, $person->role, $person->colour, $person->birthday?->format('j F'), $person->user?->email,
    ])->all())->toBe([
        ['Sam', Role::Adult, PersonColour::Sky, '14 May', 'sam@example.com'],
        ['Priya', Role::Adult, PersonColour::Pink, '23 January', 'priya@example.com'],
        ['Nora', Role::Teenager, PersonColour::Purple, '2 September', 'nora@example.com'],
        ['Theo', Role::Child, PersonColour::Orange, '8 January', null],
    ]);

    $this->post(route('login.store'), ['email' => 'sam@example.com', 'password' => 'password'])->assertRedirect(route('today'));
    $this->get(route('today'))->assertOk();
});
