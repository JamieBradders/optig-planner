<?php

use App\Enums\Role;
use App\Mail\InviteMail;
use App\Models\Family;
use App\Models\Invite;
use App\Models\Person;
use App\Models\User;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Tests\Support\FakeSmtpServer;

const ALEX = ['name' => 'Alex', 'role' => 'adult', 'email' => 'alex@example.com', 'colour' => 'pink'];

beforeEach(fn () => $this->server = null);

afterEach(function () {
    $this->server?->stop();
});

test('inviting someone emails them their link, which can still be copied', function () {
    signInAs(Role::Adult);
    Mail::fake();

    $response = $this->from('/family')->post(route('people.store'), ALEX)->assertRedirect('/family');

    $invite = Invite::query()->sole();
    $response->assertInertiaFlash('toast', [
        'type' => 'success',
        'message' => 'Alex is invited. We’ve emailed them their link.',
        'inviteLink' => $invite->url(),
    ]);
    Mail::assertSentCount(1);
    Mail::assertSent(InviteMail::class, fn (InviteMail $mail) => $mail->hasTo('alex@example.com') && str_contains($mail->render(), $invite->url()));
});

test('renewing an invite emails the new link, which can still be copied', function () {
    $invite = Invite::factory()->for(signInAs(Role::Adult), 'sender')->create(['email' => 'alex@example.com']);
    Mail::fake();

    $response = $this->post(route('people.invite.renew', $invite->person));

    $newLink = $invite->fresh()->url();
    $response->assertInertiaFlash('toast', [
        'type' => 'success',
        'message' => "The invite for {$invite->person->name} is renewed. We’ve emailed them their new link, because the old one doesn’t work any more.",
        'inviteLink' => $newLink,
    ]);
    expect($newLink)->not->toBe($invite->url());
    Mail::assertSentCount(1);
    Mail::assertSent(InviteMail::class, fn (InviteMail $mail) => $mail->hasTo('alex@example.com') && str_contains($mail->render(), $newLink));
});

test('the email says who sent it, what it is for and when it expires where the family lives', function () {
    $this->travelTo('2026-12-23 13:00:00 UTC');
    $sam = signInAs(Role::Adult);
    Family::current()->update(['name' => 'The Taylor family', 'timezone' => 'Pacific/Auckland']);
    $invite = Invite::factory()->for($sam, 'sender')->create();

    $mail = new InviteMail($invite);

    $mail->assertHasSubject('Join your family on OptiGo Planner');
    $mail->assertSeeInOrderInHtml(['Join your family', 'Sam invited you', 'works once', 'Thursday 31 December']);
    $mail->assertSeeInText($invite->url());
});

test('nobody is emailed for a child, or when there is no invite to renew', function () {
    $sam = signInAs(Role::Adult);
    $joined = Invite::factory()->for($sam, 'sender')->used()->create();
    Mail::fake();

    $this->post(route('people.store'), ['role' => 'child'] + ALEX);
    $this->post(route('people.invite.renew', $joined->person));

    Mail::assertNothingSent();
});

test('with email off, the invite is made and the app says no email was sent', function () {
    signInAs(Role::Adult);
    config(['mail.default' => 'log']);
    $log = Log::spy();

    $this->post(route('people.store'), ALEX)->assertInertiaFlash('toast', [
        'type' => 'warning',
        'message' => 'Alex is invited, but no email was sent because email isn’t set up. Send them their link.',
        'inviteLink' => Invite::query()->sole()->url(),
    ]);

    $log->shouldNotHaveReceived('debug');
});

test('with email off, renewing says no email was sent', function () {
    $invite = Invite::factory()->for(signInAs(Role::Adult), 'sender')->create();
    config(['mail.default' => 'log']);

    $this->post(route('people.invite.renew', $invite->person))->assertInertiaFlash('toast', [
        'type' => 'warning',
        'message' => "The invite for {$invite->person->name} is renewed, but no email was sent because email isn’t set up. Send them their new link, because the old one doesn’t work any more.",
        'inviteLink' => $invite->fresh()->url(),
    ]);
});

test('when the email fails, the invite is kept and the app says no email was sent', function (?string $behaviour) {
    signInAs(Role::Adult);
    $this->server = FakeSmtpServer::useForEmailBehaving($behaviour);
    $startedAt = microtime(true);

    $this->post(route('people.store'), ALEX)->assertRedirect()->assertInertiaFlash('toast', [
        'type' => 'warning',
        'message' => 'Alex is invited, but the email couldn’t be sent. Send them their link.',
        'inviteLink' => Invite::query()->sole()->url(),
    ]);

    // The tests give a mail server a second.
    expect(microtime(true) - $startedAt)->toBeLessThan(3.0);
})->with([
    'there is no mail server' => null,
    'it never answers' => 'silent',
    'it answers slowly' => 'slow',
    'it rejects the password' => 'rejects-password',
    'it rejects the sender' => 'rejects-sender',
]);

test('when a renewed invite can not be emailed, the app says so and offers the new link', function () {
    $invite = Invite::factory()->for(signInAs(Role::Adult), 'sender')->create();
    $this->server = FakeSmtpServer::useForEmailBehaving(null);

    $this->post(route('people.invite.renew', $invite->person))->assertInertiaFlash('toast', [
        'type' => 'warning',
        'message' => "The invite for {$invite->person->name} is renewed, but the email couldn’t be sent. Send them their new link, because the old one doesn’t work any more.",
        'inviteLink' => $invite->fresh()->url(),
    ]);
});

test('nobody else has to wait for the mail server to save something', function () {
    signInAs(Role::Adult);
    $level = null;
    Event::listen(MessageSending::class, function () use (&$level): void {
        $level = DB::transactionLevel();
    });
    $before = DB::transactionLevel();

    $this->post(route('people.store'), ALEX);

    expect($level)->toBe($before);
});

test('the log explains a failed email without the username, which can be a secret too, or the password', function () {
    signInAs(Role::Adult);
    $this->server = FakeSmtpServer::useForEmailBehaving('rejects-password');
    config(['mail.mailers.smtp.username' => 'server-token']);
    $path = storage_path('logs/email-test-'.getmypid().'.log');
    config(['logging.default' => 'single', 'logging.channels.single.path' => $path]);

    try {
        $this->post(route('people.store'), ALEX);
        $log = file_get_contents($path);
    } finally {
        @unlink($path);
    }

    expect($log)->toContain('authentication failed')
        ->not->toContain('open-sesame')
        ->not->toContain('server-token')
        ->not->toContain(substr(base64_encode('server-token'), 0, 8));
});

test('a broken mail server does not break asking for a password reset', function () {
    $sam = Person::factory()->for(User::factory())->create();
    $this->server = FakeSmtpServer::useForEmailBehaving(null);

    $this->post(route('password.email'), ['email' => $sam->user->email])->assertRedirect()->assertSessionHasNoErrors();
});
