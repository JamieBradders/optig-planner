<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Sleep;

beforeEach(function () {
    $this->folder = storage_path('framework/testing/claim-'.bin2hex(random_bytes(6)));
    File::makeDirectory($this->folder, recursive: true);
    File::put("{$this->folder}/database.sqlite", '');

    config(['database.connections.shared' => [
        ...config('database.connections.sqlite'),
        'database' => "{$this->folder}/database.sqlite",
    ]]);
});

afterEach(function () {
    DB::purge('shared');
    File::deleteDirectory($this->folder);
});

test('when two people submit at the same moment, one gets the account and the other is told', function () {
    Artisan::call('migrate', ['--database' => 'shared', '--force' => true]);

    // Nobody can write until both have passed every check and are about to.
    $database = DB::connection('shared')->getPdo();
    $database->exec('BEGIN IMMEDIATE');

    $emails = ['sam@example.com', 'alex@example.com'];

    $submissions = array_map(fn (string $email) => Process::env([
        'APP_ENV' => 'testing',
        'DB_CONNECTION' => 'sqlite',
        'DB_DATABASE' => "{$this->folder}/database.sqlite",
        'SESSION_DRIVER' => 'array',
        'CACHE_STORE' => 'array',
    ])->timeout(30)->start([PHP_BINARY, base_path('tests/Support/submit-setup.php'), $email, "{$this->folder}/{$email}"]), $emails);

    $deadline = microtime(true) + 20;
    while (! collect($emails)->every(fn (string $email) => File::exists("{$this->folder}/{$email}"))) {
        if (microtime(true) > $deadline) {
            $database->exec('ROLLBACK');
            $this->fail('Both submissions should be about to write: '.collect($submissions)->map(fn ($submission) => $submission->output().$submission->errorOutput())->implode("\n"));
        }

        Sleep::for(10)->milliseconds();
    }

    $database->exec('COMMIT');

    $results = collect($submissions)->map(function ($submission): array {
        $result = $submission->wait();

        return json_decode($result->output(), true) ?? $this->fail($result->output().$result->errorOutput());
    });

    [$winners, $others] = $results->partition(fn (array $result) => $result['path'] === '/setup/family');

    expect($winners)->toHaveCount(1)
        ->and($others)->toHaveCount(1)
        ->and($others->first())->toBe([
            'status' => 302,
            'path' => '/login',
            'message' => 'Someone has already set up Planner. Sign in, or ask an adult for an invite.',
            'signedInAs' => null,
        ]);

    $shared = DB::connection('shared');

    expect($shared->table('users')->pluck('email')->all())->toBe([$winners->first()['signedInAs']])
        ->and($shared->table('people')->count())->toBe(1)
        ->and($shared->table('families')->count())->toBe(1);
});
