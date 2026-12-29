<?php

use App\Enums\FirstDayOfWeek;
use App\Enums\Role;
use App\Models\Family;
use App\Models\Person;
use App\Models\User;

/**
 * What the first adult fills in at step 2.
 *
 * @param  array<string, string>  $details
 * @return array<string, string>
 */
function familyDetails(array $details = []): array
{
    return [
        'name' => 'The Taylor family',
        'timezone' => 'Europe/London',
        'first_day_of_week' => 'monday',
        ...$details,
    ];
}

/** Someone who left setup after creating their account. */
function adultHalfwayThroughSetup(): User
{
    Family::factory()->unnamed()->create();

    return Person::factory()->for(User::factory())->create()->user;
}

test('creating the first account leads to naming the family', function () {
    $this->followingRedirects()
        ->post('/setup', ['name' => 'Sam', 'email' => 'sam@example.com', 'password' => '12345678'])
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('setup/family'));
});

test('every page returns to naming the family until it is saved', function (string $method, string $address) {
    $this->actingAs(adultHalfwayThroughSetup())
        ->call($method, $address)
        ->assertRedirect(route('setup.family'));
})->with([
    'the front page' => ['GET', '/'],
    'Today' => ['GET', '/today'],
    'Family' => ['GET', '/family'],
    'the first step of setup' => ['GET', '/setup'],
    'sign in' => ['GET', '/login'],
    'a profile' => ['GET', '/settings/profile'],
    'changing a profile' => ['PATCH', '/settings/profile'],
]);

test('signing out and in again returns to naming the family', function () {
    $adult = adultHalfwayThroughSetup();

    $this->actingAs($adult)->post('/logout');
    $this->assertGuest();

    $this->followingRedirects()
        ->post('/login', ['email' => $adult->email, 'password' => 'password'])
        ->assertInertia(fn ($page) => $page->component('setup/family'));

    $this->assertAuthenticatedAs($adult);
});

test('a visitor cannot name the family', function () {
    adultHalfwayThroughSetup();

    $this->get('/setup/family')->assertRedirect(route('login'));
    $this->put('/setup/family', familyDetails())->assertRedirect(route('login'));

    expect(Family::current()->name)->toBeNull();
});

test('only an adult can name the family', function (Role $role) {
    $adult = adultHalfwayThroughSetup();
    $adult->person->update(['role' => $role]);

    $this->actingAs($adult)->put('/setup/family', familyDetails())->assertForbidden();

    expect(Family::current()->name)->toBeNull();
})->with(['a teenager' => Role::Teenager, 'a child' => Role::Child]);

test('saving the family leads to adding people', function (string $day, FirstDayOfWeek $saved) {
    $this->actingAs(adultHalfwayThroughSetup())
        ->put('/setup/family', familyDetails(['first_day_of_week' => $day]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('setup.people'));

    expect(Family::current())
        ->name->toBe('The Taylor family')
        ->timezone->toBe('Europe/London')
        ->first_day_of_week->toBe($saved);

    $this->get('/setup/people')->assertOk();
})->with([
    'from Monday' => ['monday', FirstDayOfWeek::Monday],
    'from Saturday' => ['saturday', FirstDayOfWeek::Saturday],
    'from Sunday' => ['sunday', FirstDayOfWeek::Sunday],
]);

test('any time zone can be chosen', function () {
    $this->actingAs(adultHalfwayThroughSetup())
        ->get('/setup/family')
        ->assertInertia(fn ($page) => $page
            ->component('setup/family')
            ->where('timeZones', fn ($zones) => $zones->contains('Europe/London')
                && $zones->contains('America/Argentina/Buenos_Aires')
                && $zones->contains('Pacific/Chatham')
                && $zones->contains('UTC')));
});

// The page swaps older names of cities for new ones, because not every server knows them.
test('a time zone that is not a city is accepted', function (string $timezone) {
    $this->actingAs(adultHalfwayThroughSetup())
        ->put('/setup/family', familyDetails(['timezone' => $timezone]))
        ->assertSessionHasNoErrors();

    expect(Family::current()->timezone)->toBe($timezone);
})->with(['Etc/UTC', 'Etc/GMT+5']);

test('naming the family says what to fix', function (array $details, string $field, string $message) {
    $this->actingAs(adultHalfwayThroughSetup())
        ->from('/setup/family')
        ->put('/setup/family', familyDetails($details))
        ->assertRedirect('/setup/family')
        ->assertSessionHasErrors([$field => $message]);

    expect(Family::current()->name)->toBeNull();
})->with([
    'no name' => [['name' => ' '], 'name', 'Enter a name for your family.'],
    'no time zone' => [['timezone' => ''], 'timezone', 'Choose a time zone.'],
    'a time zone that does not exist' => [['timezone' => 'Europe/Narnia'], 'timezone', 'Choose a time zone.'],
    'no first day' => [['first_day_of_week' => ''], 'first_day_of_week', 'Choose the day your week starts on.'],
    'another first day' => [['first_day_of_week' => 'tuesday'], 'first_day_of_week', 'Choose the day your week starts on.'],
]);

test('going back to the family shows what was saved, and can change it', function () {
    $this->actingAs(adultHalfwayThroughSetup());
    $this->put('/setup/family', familyDetails(['first_day_of_week' => 'sunday']));

    $this->get('/setup/family')->assertInertia(fn ($page) => $page
        ->component('setup/family')
        ->where('family.name', 'The Taylor family')
        ->where('family.timezone', 'Europe/London')
        ->where('family.first_day_of_week', 'sunday'));

    $this->put('/setup/family', familyDetails(['name' => 'The Smiths']))->assertRedirect(route('setup.people'));

    expect(Family::current()->name)->toBe('The Smiths');
});

test('a family cannot be named through setup once it is finished', function () {
    Family::factory()->create(['name' => 'The Taylor family']);
    $this->actingAs(Person::factory()->for(User::factory())->create()->user);

    $this->get('/setup/family')->assertRedirect(route('today'));
    $this->put('/setup/family', familyDetails(['name' => 'The Smiths']))->assertRedirect(route('today'));

    expect(Family::current()->name)->toBe('The Taylor family');
});
