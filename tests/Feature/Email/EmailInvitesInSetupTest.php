<?php

use App\Enums\Role;
use App\Mail\InviteMail;
use App\Models\Family;
use App\Models\Invite;
use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Support\FakeSmtpServer;

beforeEach(fn () => $this->server = null);

afterEach(function () {
    $this->server?->stop();
});

/** Finish setup with these people on the list, as teenagers. */
function finishSetupWith(string ...$names): void
{
    Family::factory()->addingPeople()->create();
    signInAs(Role::Adult);

    foreach ($names as $name) {
        test()->post(route('setup.people.add'), ['name' => $name, 'role' => 'teenager', 'email' => strtolower($name).'@example.com'])
            ->assertSessionHasNoErrors();
    }

    test()->post(route('setup.finish'))->assertRedirect(route('setup.ready'));
}

/** Check what the last page of setup says about each person's email. */
function assertReadyPageSays(bool $isEmailOn, array $emailed): void
{
    // It can be reloaded, and says the same.
    foreach (range(1, 2) as $visit) {
        test()->get(route('setup.ready'))->assertInertia(fn (Assert $page) => $page
            ->where('isEmailOn', $isEmailOn)
            ->where('invited', fn ($invited) => $invited->pluck('isEmailed', 'name')->all() === $emailed
                && $invited->pluck('link')->all() === Invite::query()->orderBy('id')->get()->map->url()->all()));
    }
}

test('finishing setup emails everyone who was invited', function () {
    Mail::fake();

    finishSetupWith('Priya', 'Nora');

    Mail::assertSentCount(2);
    foreach (Invite::all() as $invite) {
        Mail::assertSent(InviteMail::class, fn (InviteMail $mail) => $mail->hasTo($invite->email) && str_contains($mail->render(), $invite->url()));
    }
    assertReadyPageSays(isEmailOn: true, emailed: ['Priya' => true, 'Nora' => true]);
});

test('with email off, the last page says so', function () {
    config(['mail.default' => 'log']);

    finishSetupWith('Priya', 'Nora');

    assertReadyPageSays(isEmailOn: false, emailed: ['Priya' => false, 'Nora' => false]);
});

test('when emails fail, everyone is still invited and the last page says who was not emailed', function (?string $behaviour) {
    $this->server = FakeSmtpServer::useForEmailBehaving($behaviour);

    finishSetupWith('Priya', 'Nora');

    assertReadyPageSays(isEmailOn: true, emailed: ['Priya' => false, 'Nora' => false]);
})->with(['there is no mail server' => null, 'it rejects the sender' => 'rejects-sender']);

test('one address that is refused does not stop the others', function () {
    $this->server = FakeSmtpServer::useForEmailBehaving('rejects-priya');

    finishSetupWith('Priya', 'Nora');

    assertReadyPageSays(isEmailOn: true, emailed: ['Priya' => false, 'Nora' => true]);
    expect($this->server->received())->toContain('RCPT TO:<nora@example.com>');
});

test('one address the mail server can not take does not stop the others', function () {
    // It doesn't offer SMTPUTF8, which an address with an accent needs.
    $this->server = FakeSmtpServer::useForEmailBehaving('unencrypted');

    finishSetupWith('José', 'Nora');

    assertReadyPageSays(isEmailOn: true, emailed: ['José' => false, 'Nora' => true]);
});

test('the wait does not grow with the number of people when the mail server is slow', function (string $behaviour) {
    $this->server = FakeSmtpServer::useForEmailBehaving($behaviour);
    $startedAt = microtime(true);

    finishSetupWith('Priya', 'Nora', 'Alex', 'Kit', 'Robin', 'Jo');

    // The tests give a mail server a second.
    expect(microtime(true) - $startedAt)->toBeLessThan(3.0);
    $this->assertDatabaseCount('invites', 6);
})->with(['it never answers' => 'silent', 'it answers slowly' => 'slow', 'it takes a while over each email' => 'unhurried']);
