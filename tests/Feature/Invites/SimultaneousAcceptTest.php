<?php

use App\Models\Invite;
use App\Models\Person;
use App\Models\User;
use Tests\Support\SimultaneousRequests;

beforeEach(fn () => $this->requests = new SimultaneousRequests);
afterEach(fn () => $this->requests->cleanUp());

test('when two people use the same link at the same moment, one joins and the other is told it does not work', function () {
    $link = $this->requests->fill(function (): string {
        $sam = Person::factory()->for(User::factory())->create(['name' => 'Sam']);

        return Invite::factory()->for($sam, 'sender')->create(['email' => 'nora@example.com'])->url();
    });

    $results = $this->requests->submit(parse_url($link, PHP_URL_PATH), [
        ['name' => 'Nora', 'password' => 'first-password'],
        ['name' => 'Someone else', 'password' => 'second-password'],
    ]);

    [$joined, $others] = $results->partition(fn (array $result) => $result['path'] === '/today');

    expect($joined)->toHaveCount(1)
        ->and($joined->first()['signedInAs'])->toBe('nora@example.com')
        ->and($others)->toHaveCount(1)
        ->and($others->first())->status->toBe(410)->signedInAs->toBeNull();

    $name = $joined->keys()->first() === 0 ? 'Nora' : 'Someone else';
    $shared = $this->requests->database();

    expect($shared->table('users')->where('email', 'nora@example.com')->pluck('name')->all())->toBe([$name])
        ->and($shared->table('people')->where('name', $name)->whereNotNull('user_id')->count())->toBe(1);
});
