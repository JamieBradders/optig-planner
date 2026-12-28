<?php

use App\Actions\FinishSetup;
use App\Enums\PersonColour;
use App\Enums\Role;
use App\Models\Family;
use App\Models\Invite;
use App\Models\Person;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;

const PRIYA = ['name' => 'Priya', 'role' => 'adult', 'email' => 'priya@example.com'];
const NORA = ['name' => 'Nora', 'role' => 'teenager', 'email' => 'nora@example.com'];
const THEO = ['name' => 'Theo', 'role' => 'child', 'email' => ''];

/** Sam, who has named the family and is adding the people in it. */
function samAddingPeople(Role $role = Role::Adult): Person
{
    Family::factory()->addingPeople()->create();
    $sam = signInAs($role);
    $sam->user->update(['email' => 'sam@example.com']);

    return $sam;
}

/**
 * Add someone to the list in step 3.
 *
 * @param  array<string, string|null>  $details
 */
function addInSetup(array $details): TestResponse
{
    return test()->from(route('setup.people'))->post(route('setup.people.add'), $details);
}

test('people are listed with a colour chosen for them, and nobody is created or invited yet', function () {
    samAddingPeople();

    foreach ([PRIYA, NORA, THEO] as $details) {
        addInSetup($details)->assertSessionHasNoErrors()->assertRedirect(route('setup.people'));
    }

    $this->get(route('setup.people'))->assertInertia(fn (Assert $page) => $page
        ->component('setup/people')
        ->has('family', 1)
        ->where('family.0.name', 'Sam')
        ->where('family.0.email', 'sam@example.com')
        ->where('added', fn (Collection $added) => $added->map(fn (array $person) => Arr::except($person, 'id'))->all() === [
            ['name' => 'Priya', 'role' => 'adult', 'email' => 'priya@example.com', 'colour' => 'indigo'],
            ['name' => 'Nora', 'role' => 'teenager', 'email' => 'nora@example.com', 'colour' => 'purple'],
            ['name' => 'Theo', 'role' => 'child', 'email' => null, 'colour' => 'pink'],
        ]));
    $this->assertDatabaseCount('people', 1);
    $this->assertDatabaseEmpty('invites');
});

test('someone can be taken off the list, and their colour and email address used again', function () {
    samAddingPeople();
    addInSetup(PRIYA);
    addInSetup(NORA);

    $priya = Family::current()->people_to_add[0]['id'];

    $this->delete(route('setup.people.remove', $priya))->assertRedirect(route('setup.people'));
    addInSetup(['email' => 'priya@example.com'] + NORA)->assertSessionHasNoErrors();

    // A page that was open all along still offers to take Priya off, who had the same colour.
    $this->delete(route('setup.people.remove', $priya))->assertRedirect(route('setup.people'));

    $this->get(route('setup.people'))->assertInertia(fn (Assert $page) => $page
        ->has('added', 2)
        ->where('added.0.colour', 'purple')
        ->where('added.1.colour', 'indigo')
        ->where('added.1.email', 'priya@example.com'));
});

test('the list is kept after going back, and after signing out and in again', function () {
    $sam = samAddingPeople();
    addInSetup(PRIYA);

    $this->put('/setup/family', ['name' => 'The Smiths', 'timezone' => 'Europe/London', 'first_day_of_week' => 'monday']);
    $this->post('/logout');
    $this->actingAs($sam->user);

    $this->get(route('setup.people'))->assertInertia(fn (Assert $page) => $page->where('added.0.name', 'Priya'));
});

test('the step says what to fix', function (array $details, string $field, string $message) {
    samAddingPeople();
    addInSetup(PRIYA);

    addInSetup($details)->assertSessionHasErrors([$field => $message]);

    $this->get(route('setup.people'))->assertInertia(fn (Assert $page) => $page->has('added', 1));
})->with([
    'no name' => [['name' => ' '] + THEO, 'name', 'Enter a name.'],
    'no role' => [['role' => ''] + THEO, 'role', 'Choose what they can do.'],
    'no email address' => [['email' => ''] + NORA, 'email', 'Enter their email address.'],
    'half an email address' => [['email' => 'nora@'] + NORA, 'email', 'Enter an email address, such as nora@example.com.'],
    'their own email address' => [['email' => 'Sam@example.com'] + NORA, 'email', 'Someone in your family already uses that email address.'],
    'an email address on the list' => [['email' => 'PRIYA@example.com'] + NORA, 'email', 'Someone in your family already uses that email address.'],
]);

test('a sixteenth person fits, and a seventeenth is refused', function () {
    samAddingPeople();

    foreach (range(1, 15) as $number) {
        addInSetup(['name' => "Child {$number}"] + THEO)->assertSessionHasNoErrors();
    }

    addInSetup(THEO)->assertSessionHasErrors(['colour' => 'Your family already has 16 people, which is the most Planner can hold.']);
});

test('finishing creates everyone and invites the adults and teenagers', function () {
    $this->travelTo('2026-12-23 14:40:00');
    $sam = samAddingPeople();
    addInSetup(PRIYA);
    addInSetup(NORA);
    addInSetup(THEO);

    $this->post(route('setup.finish'))->assertSessionHasNoErrors()->assertRedirect(route('setup.ready'));

    expect(Person::query()->orderBy('id')->get()->map(fn (Person $person) => [$person->name, $person->role, $person->colour])->all())->toBe([
        ['Sam', Role::Adult, PersonColour::Sky],
        ['Priya', Role::Adult, PersonColour::Indigo],
        ['Nora', Role::Teenager, PersonColour::Purple],
        ['Theo', Role::Child, PersonColour::Pink],
    ]);

    $links = Invite::query()->orderBy('id')->get();
    expect($links->pluck('email')->all())->toBe(['priya@example.com', 'nora@example.com'])
        ->and($links->pluck('sender_id')->unique()->all())->toBe([$sam->id]);

    $this->get(route('setup.ready'))->assertInertia(fn (Assert $page) => $page
        ->component('setup/ready')
        ->has('invited', 2)
        ->where('invited.0.name', 'Priya')
        ->where('invited.0.email', 'priya@example.com')
        ->where('invited.0.link', $links[0]->url())
        ->where('invited.1.link', $links[1]->url()));

    $this->post('/logout');
    $this->get($links[1]->url())->assertInertia(fn (Assert $page) => $page->component('invite/join'));
});

test('finishing without inviting anyone opens Planner', function (array $people, int $count) {
    samAddingPeople();

    foreach ($people as $details) {
        addInSetup($details);
    }

    $this->post(route('setup.finish'))->assertRedirect(route('today'));

    $this->assertDatabaseCount('people', $count);
    $this->get(route('setup.ready'))->assertRedirect(route('today'));
})->with([
    'skipping the step' => [[], 1],
    'only a child' => [[THEO], 2],
]);

test('setup can\'t be reached again once it is finished', function (string $method, string $address) {
    samAddingPeople();
    addInSetup(PRIYA);
    $this->post(route('setup.finish'));
    $this->get(route('today'))->assertOk();

    $this->call($method, $address, NORA)->assertRedirect(route('today'));

    $this->assertDatabaseCount('people', 2);
    $this->assertDatabaseCount('invites', 1);
})->with([
    'the account' => ['GET', '/setup'],
    'the family' => ['GET', '/setup/family'],
    'the people' => ['GET', '/setup/people'],
    'adding someone' => ['POST', '/setup/people'],
    'taking someone off' => ['DELETE', '/setup/people/someone'],
    'finishing again' => ['POST', '/setup/finish'],
    'the last page' => ['GET', '/setup/ready'],
]);

test('the last page can be reloaded until Planner is opened', function () {
    samAddingPeople();
    addInSetup(PRIYA);
    $this->post(route('setup.finish'));

    $this->get(route('setup.ready'))->assertOk();
    $this->get(route('setup.ready'))->assertOk();
});

test('the last page is not shown before finishing', function () {
    samAddingPeople();

    $this->followingRedirects()->get(route('setup.ready'))->assertInertia(fn (Assert $page) => $page->component('setup/people'));
});

test('every page returns to adding people until it is finished', function (string $method, string $address) {
    samAddingPeople();
    addInSetup(PRIYA);

    $this->call($method, $address)->assertRedirect(route('setup.people'));

    $this->get(route('setup.people'))->assertInertia(fn (Assert $page) => $page->has('added', 1));
})->with([
    'the front page' => ['GET', '/'],
    'Today' => ['GET', '/today'],
    'Family' => ['GET', '/family'],
    'adding someone from Family' => ['POST', '/family/people'],
    'the first step of setup' => ['GET', '/setup'],
]);

test('adding the same person twice at the same moment lists them once', function () {
    samAddingPeople();
    $isFirst = true;

    // The other request is let in at the same time, and saved just before this one writes anything.
    DB::connection()->beforeStartingTransaction(function () use (&$isFirst): void {
        if ($isFirst) {
            $isFirst = false;
            Family::change(fn (Family $family) => $family->listPerson(NORA));
        }
    });

    addInSetup(NORA)->assertSessionHasErrors(['email' => 'Someone in your family already uses that email address.']);

    $this->get(route('setup.people'))->assertInertia(fn (Assert $page) => $page->has('added', 1));
});

test('only an adult can add people in setup', function (Role $role) {
    samAddingPeople($role);

    $this->get(route('setup.people'))->assertForbidden();
    addInSetup(NORA)->assertForbidden();
    $this->delete(route('setup.people.remove', 'someone'))->assertForbidden();
    $this->post(route('setup.finish'))->assertForbidden();
    $this->get(route('setup.ready'))->assertForbidden();
})->with(['a teenager' => Role::Teenager, 'a child' => Role::Child]);

test('a visitor can not add people in setup', function () {
    Family::factory()->addingPeople()->create();
    User::factory()->create();

    $this->get(route('setup.people'))->assertRedirect(route('login'));
    addInSetup(NORA)->assertRedirect(route('login'));
    $this->delete(route('setup.people.remove', 'someone'))->assertRedirect(route('login'));
    $this->post(route('setup.finish'))->assertRedirect(route('login'));
    $this->get(route('setup.ready'))->assertRedirect(route('login'));
});

test('finishing twice at the same moment adds everyone once', function () {
    samAddingPeople();
    addInSetup(NORA);
    $isFirst = true;

    // The other request is let in at the same time, and finishes just before this one writes anything.
    DB::connection()->beforeStartingTransaction(function () use (&$isFirst): void {
        if ($isFirst) {
            $isFirst = false;
            app(FinishSetup::class)->finish(Person::query()->where('name', 'Sam')->sole());
        }
    });

    $this->post(route('setup.finish'))->assertSessionHasNoErrors();

    expect(Person::query()->pluck('name')->all())->toBe(['Sam', 'Nora']);
    $this->assertDatabaseCount('invites', 1);
});
