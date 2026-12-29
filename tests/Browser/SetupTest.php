<?php

use App\Enums\FirstDayOfWeek;
use App\Models\Family;
use App\Models\Invite;
use App\Models\Person;
use App\Models\User;
use Tests\Support\FakeSmtpServer;

/** The sideways scroll of a page, which should be none. */
function sidewaysScroll(mixed $page): int
{
    return $page->script('document.documentElement.scrollWidth - document.documentElement.clientWidth');
}

test('the first person sets up their account, family and everyone in it, and lands in the app', function (string $visit) {
    config(['mail.default' => 'log']);

    $page = $visit('/')
        ->assertPathIs('/setup')
        ->assertSee('Step 1 of 3')
        ->assertNoAccessibilityIssues();

    expect($page->script("document.querySelectorAll('input[type=\"password\"]').length"))->toBe(1)
        ->and(sidewaysScroll($page))->toBe(0);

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
        ->and(sidewaysScroll($page))->toBe(0);

    $page->click('Continue')
        ->assertSee('Enter a name for your family.')
        ->fill('name', 'The Taylor family')
        ->select('timezone', 'Pacific/Chatham')
        ->assertDontSee('Taken from your browser')
        ->click('Saturday')
        ->click('Continue')
        ->assertPathIs('/setup/people')
        ->assertSee('Step 3 of 3')
        ->assertSee('sam@example.com')
        ->assertSee('Skip for now')
        ->assertNoAccessibilityIssues();

    expect(sidewaysScroll($page))->toBe(0);

    $page->fill('#person-name', 'Priya')
        ->assertDontSee('Skip for now')
        ->click('Add person')
        ->assertSee('Enter their email address.')
        ->fill('#person-email', 'priya@example.com')
        ->click('Add person')
        ->assertSeeIn('main ul > li:nth-child(2)', 'priya@example.com')
        ->assertValue('#person-name', '')
        ->fill('#person-name', 'Alex')
        ->click('Child')
        ->assertMissing('#person-email')
        ->click('Add person')
        ->assertSeeIn('main ul > li:nth-child(3)', 'No sign-in')
        ->click('button[aria-label="Take Alex off"]')
        ->assertDontSee('No sign-in')
        // Going back keeps the list, what is half typed, and what was saved.
        ->fill('#person-name', 'Nora')
        ->click('Teenager')
        ->click('Back')
        ->assertPathIs('/setup/family')
        ->assertValue('#name', 'The Taylor family')
        ->assertValue('#timezone', 'Pacific/Chatham')
        ->assertChecked('first_day_of_week', 'saturday')
        ->click('Continue')
        ->assertPathIs('/setup/people')
        ->assertSee('priya@example.com')
        ->assertValue('#person-name', 'Nora')
        ->assertChecked('role', 'teenager')
        ->assertNoAccessibilityIssues();

    // Someone still being typed is added too, once nothing is missing.
    $page->click('Finish')
        ->assertSee('Enter their email address.')
        ->assertPathIs('/setup/people');
    $this->assertDatabaseEmpty('invites');

    $page->fill('#person-email', 'nora@example.com')
        ->click('Finish')
        ->assertPathIs('/setup/ready')
        ->assertSee('Email isn’t set up on this server')
        ->assertNoAccessibilityIssues();

    expect(sidewaysScroll($page))->toBe(0)
        ->and(Person::query()->orderBy('id')->pluck('name')->all())->toBe(['Sam', 'Priya', 'Nora']);

    $page->script('() => { navigator.clipboard.writeText = async (text) => { window.copied = text; }; }');
    $page->click('button[aria-label="Copy invite link for Nora"]')->assertSee('Invite link copied.');

    expect($page->script('window.copied'))->toBe(Invite::query()->where('email', 'nora@example.com')->sole()->url());

    $page->click('Open Planner')
        ->assertPathIs('/today')
        ->navigate('/setup/people')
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
        ->assertPathIs('/setup/people')
        ->click('Skip for now')
        ->assertPathIs('/today')
        ->assertNoJavaScriptErrors();

    expect(Family::current()->timezone)->toBe($saved);
})->with([
    'a city' => ['America/New_York', 'America/New_York', 'New York'],
    'a city browsers know by an older name' => ['Asia/Kolkata', 'Asia/Kolkata', 'Kolkata'],
    'Chuuk, by its older name' => ['Pacific/Chuuk', 'Pacific/Chuuk', 'Chuuk'],
    'Pohnpei, by its older name' => ['Pacific/Pohnpei', 'Pacific/Pohnpei', 'Pohnpei'],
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

test('the browser\'s back button keeps what was entered, and can\'t reopen setup', function () {
    Family::factory()->unnamed()->create();
    $this->actingAs(Person::factory()->for(User::factory())->create()->user);

    $page = visitOnPhone('/setup/family')
        ->fill('name', 'The Taylor family')
        ->click('Sunday')
        ->click('Continue')
        ->assertPathIs('/setup/people')
        ->fill('#person-name', 'Theo');

    $page->script('history.back()');
    $page->assertPathIs('/setup/family')
        ->assertValue('#name', 'The Taylor family')
        ->assertChecked('first_day_of_week', 'sunday')
        ->click('Continue')
        ->assertPathIs('/setup/people')
        ->assertValue('#person-name', 'Theo')
        // An email address that is no longer asked for doesn't count as someone.
        ->fill('#person-email', 'theo@example.com')
        ->fill('#person-name', '')
        ->click('Child')
        ->click('Skip for now')
        ->assertPathIs('/today');

    $page->script('history.back()');
    $page->assertMissing('#person-name')
        ->assertPathIs('/today')
        ->assertNoJavaScriptErrors();
});

test('the last page says who was emailed', function (?string $behaviour, string $message) {
    Family::factory()->addingPeople()->create();
    $this->actingAs(Person::factory()->for(User::factory())->create(['name' => 'Sam'])->user);

    foreach (['Priya', 'Nora'] as $name) {
        Family::change(fn (Family $family) => $family->listPerson(['name' => $name, 'role' => 'adult', 'email' => strtolower($name).'@example.com']));
    }

    $server = FakeSmtpServer::useForEmailBehaving($behaviour);

    try {
        $page = visitOnPhone('/setup/people')
            ->click('Finish')
            ->assertPathIs('/setup/ready')
            ->assertSee($message)
            ->assertVisible('button[aria-label="Copy invite link for Priya"]')
            ->assertVisible('button[aria-label="Copy invite link for Nora"]')
            ->assertNoAccessibilityIssues()
            ->assertNoJavaScriptErrors();
    } finally {
        $server?->stop();
    }

    expect(sidewaysScroll($page))->toBe(0);
})->with([
    'everyone' => ['unencrypted', 'We’ve emailed everyone an invite. You can also copy a link and send it yourself.'],
    'nobody' => [null, 'The emails couldn’t be sent, so send each person their link. Each one works once, for 7 days.'],
    'not Priya' => ['rejects-priya', 'We couldn’t email Priya, so send them their link yourself. Everyone else has been emailed an invite.'],
]);
