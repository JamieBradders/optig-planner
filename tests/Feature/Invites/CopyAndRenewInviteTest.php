<?php

use App\Enums\Role;
use App\Models\Invite;
use App\Models\Person;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

/** The link an adult can copy from the family page, for the second person in the family. */
function linkOnFamilyPage(): ?string
{
    return test()->get(route('family'))->assertOk()->inertiaProps('details.1.invite.link');
}

test('an adult can copy the same link again, and is offered it straight after inviting', function () {
    signInAs(Role::Adult);

    $this->post(route('people.store'), ['name' => 'Nora', 'role' => 'teenager', 'email' => 'nora@example.com', 'colour' => 'purple'])
        ->assertInertiaFlash('toast.message', 'Nora is invited. We’ve emailed them their link.')
        ->assertInertiaFlash('toast.inviteLink', $link = Invite::query()->sole()->url());

    expect(linkOnFamilyPage())->toBe($link)
        ->and(linkOnFamilyPage())->toBe($link);
});

test('a teenager sees who is invited, but not the link', function () {
    $nora = signInAs(Role::Teenager);
    Invite::factory()->for($nora, 'sender')->create();

    $this->get(route('family'))->assertInertia(fn (Assert $page) => $page
        ->where('details.1.invite.isExpired', false)
        ->where('details.1.invite.link', null));
});

test('no other page is given the link', function () {
    $sam = signInAs(Role::Adult);
    $invite = Invite::factory()->for($sam, 'sender')->create();

    expect($this->get(route('today'))->getContent())->not->toContain(Str::afterLast($invite->url(), '/'));
});

test('reading the database does not reveal the token', function () {
    $invite = Invite::factory()->create();
    $token = Str::afterLast($invite->url(), '/');

    expect(json_encode(DB::table('invites')->first()))->not->toContain($token)
        ->and(strlen($token))->toBeGreaterThanOrEqual(40);
});

test('the sessions in the database do not reveal the token either', function () {
    config(['session.driver' => 'database']);
    signInAs(Role::Adult);
    $sessions = fn (): string => DB::table('sessions')->pluck('payload')->map(fn (string $payload) => base64_decode($payload))->implode("\n");

    // The link is kept for a moment, to offer it for copying.
    $this->post(route('people.store'), ['name' => 'Nora', 'role' => 'teenager', 'email' => 'nora@example.com', 'colour' => 'purple']);
    $link = Invite::query()->sole()->url();
    expect($sessions())->not->toBeEmpty()->not->toContain(Str::afterLast($link, '/'));

    // The last page someone opened is kept too.
    $this->post(route('logout'));
    $this->get($link)->assertOk();
    expect($sessions())->not->toBeEmpty()->not->toContain(Str::afterLast($link, '/'));
});

test('renewing replaces the link, restarts the 7 days and says who sent it', function (int $daysLater, string $expiresAt) {
    $this->travelTo('2026-12-23 14:40:00');
    $sam = signInAs(Role::Adult);
    $priya = Person::factory()->create(['name' => 'Priya', 'colour' => 'pink']);
    $invite = Invite::factory()->for($priya, 'sender')->create();
    $oldLink = $invite->url();
    $this->travel($daysLater)->days();

    $this->from('/family')->post(route('people.invite.renew', $invite->person))
        ->assertRedirect('/family')
        ->assertInertiaFlash('toast.message', "The invite for {$invite->person->name} is renewed. We’ve emailed them their new link, because the old one doesn’t work any more.")
        ->assertInertiaFlash('toast.inviteLink', $newLink = $invite->fresh()->url());

    expect($newLink)->not->toBe($oldLink)
        ->and($invite->fresh())
        ->expires_at->toDateTimeString()->toBe($expiresAt)
        ->sender->id->toBe($sam->id);
})->with(['while it still works' => [2, '2027-01-01 14:40:00'], 'after it expired' => [30, '2027-01-29 14:40:00']]);

test('someone who has just joined can not be invited again', function () {
    $sam = signInAs(Role::Adult);
    $invite = Invite::factory()->for($sam, 'sender')->used()->create();

    $this->from('/family')->post(route('people.invite.renew', $invite->person))
        ->assertRedirect('/family')
        ->assertInertiaFlash('toast.type', 'error')
        ->assertInertiaFlash('toast.message', "{$invite->person->name} has no invite to renew. They may have just joined.");

    expect($invite->fresh()->token_hash)->toBe($invite->token_hash);
});

test('someone who joins at the moment their invite is renewed stays joined', function () {
    $sam = signInAs(Role::Adult);
    $invite = Invite::factory()->for($sam, 'sender')->create();
    $isFirst = true;

    // They join after the invite was read, and just before it is written.
    DB::connection()->beforeExecuting(function (string $query) use (&$isFirst): void {
        if ($isFirst && str_starts_with($query, 'update "invites"')) {
            $isFirst = false;
            DB::table('invites')->update(['used_at' => now()]);
        }
    });

    $this->post(route('people.invite.renew', $invite->person))->assertInertiaFlash('toast.type', 'error');

    expect($invite->fresh())->used_at->not->toBeNull()->token_hash->toBe($invite->token_hash);
});

test('a teenager can not renew an invite', function () {
    $invite = Invite::factory()->for(signInAs(Role::Teenager), 'sender')->create();

    $this->post(route('people.invite.renew', $invite->person))->assertForbidden();

    expect($invite->fresh()->token_hash)->toBe($invite->token_hash);
});

test('a visitor can not renew an invite', function () {
    $sam = Person::factory()->for(User::factory())->create();
    $invite = Invite::factory()->for($sam, 'sender')->create();

    $this->post(route('people.invite.renew', $invite->person))->assertRedirect(route('login'));

    expect($invite->fresh()->token_hash)->toBe($invite->token_hash);
});
