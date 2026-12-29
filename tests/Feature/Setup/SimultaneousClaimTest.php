<?php

use Tests\Support\SimultaneousRequests;

beforeEach(fn () => $this->requests = new SimultaneousRequests);
afterEach(fn () => $this->requests->cleanUp());

test('when two people submit at the same moment, one gets the account and the other is told', function () {
    $results = $this->requests->submit('/setup', [
        ['name' => 'Sam', 'email' => 'sam@example.com', 'password' => '12345678'],
        ['name' => 'Sam', 'email' => 'alex@example.com', 'password' => '12345678'],
    ]);

    [$winners, $others] = $results->partition(fn (array $result) => $result['path'] === '/setup/family');

    expect($winners)->toHaveCount(1)
        ->and($others)->toHaveCount(1)
        ->and($others->first())->toBe([
            'status' => 302,
            'path' => '/login',
            'message' => 'Someone has already set up Planner. Sign in, or ask an adult for an invite.',
            'signedInAs' => null,
        ]);

    $shared = $this->requests->database();

    expect($shared->table('users')->pluck('email')->all())->toBe([$winners->first()['signedInAs']])
        ->and($shared->table('people')->count())->toBe(1)
        ->and($shared->table('families')->count())->toBe(1);
});
