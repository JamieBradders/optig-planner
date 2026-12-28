<?php

use App\Models\Family;

afterEach(fn () => date_default_timezone_set(config('app.timezone')));

test('today is the date where the family lives, not where the server is', function (string $server, string $family, string $moment, string $today) {
    date_default_timezone_set($server);
    $this->travelTo(new DateTimeImmutable($moment));

    Family::factory()->create(['timezone' => $family]);

    expect(Family::current()->today()->toDateString())->toBe($today);
})->with([
    'just before midnight, behind the server' => ['UTC', 'America/New_York', '2026-12-24T04:59:59Z', '2026-12-23'],
    'at midnight, behind the server' => ['UTC', 'America/New_York', '2026-12-24T05:00:00Z', '2026-12-24'],
    'just before midnight, ahead of the server' => ['America/Los_Angeles', 'Pacific/Auckland', '2026-12-31T10:59:59Z', '2026-12-31'],
    'at midnight, ahead of the server' => ['America/Los_Angeles', 'Pacific/Auckland', '2026-12-31T11:00:00Z', '2027-01-01'],
    'just before midnight in summer time' => ['UTC', 'Europe/London', '2026-07-01T22:59:59Z', '2026-07-01'],
    'at midnight in summer time' => ['UTC', 'Europe/London', '2026-07-01T23:00:00Z', '2026-07-02'],
    'just before midnight on the day the clocks go forward' => ['UTC', 'America/New_York', '2026-03-09T03:59:59Z', '2026-03-08'],
    'just before midnight on the day the clocks go back' => ['UTC', 'America/New_York', '2026-11-02T04:59:59Z', '2026-11-01'],
    'just before midnight on 29 February' => ['UTC', 'America/New_York', '2028-03-01T04:59:59Z', '2028-02-29'],
]);

test('there is no today until the family has a time zone', function () {
    Family::factory()->unnamed()->create();

    Family::current()->today();
})->throws(LogicException::class);
