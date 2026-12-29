<?php

namespace Tests\Support;

use Closure;
use Illuminate\Database\Connection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Sleep;
use RuntimeException;

/**
 * Submits forms at the same moment, each in a process of its own, to a database file that they share.
 */
class SimultaneousRequests
{
    private string $folder;

    public function __construct()
    {
        $this->folder = storage_path('framework/testing/simultaneous-'.bin2hex(random_bytes(6)));
        File::makeDirectory($this->folder, recursive: true);
        File::put("{$this->folder}/database.sqlite", '');

        config(['database.connections.shared' => [
            ...config('database.connections.sqlite'),
            'database' => "{$this->folder}/database.sqlite",
        ]]);

        Artisan::call('migrate', ['--database' => 'shared', '--force' => true]);
    }

    /**
     * The database they share.
     */
    public function database(): Connection
    {
        return DB::connection('shared');
    }

    /**
     * Fill the shared database, with factories for example.
     *
     * @template TValue
     *
     * @param  Closure(): TValue  $fill
     * @return TValue
     */
    public function fill(Closure $fill): mixed
    {
        $default = DB::getDefaultConnection();
        DB::setDefaultConnection('shared');

        try {
            return $fill();
        } finally {
            DB::setDefaultConnection($default);
        }
    }

    /**
     * Submit every form to one address. Nobody can write until all of them have passed every check and are about to.
     *
     * @param  list<array<string, string>>  $forms
     * @return Collection<int, array{status: int, path: string|null, message: string|null, signedInAs: string|null}>
     */
    public function submit(string $path, array $forms): Collection
    {
        $database = $this->database()->getPdo();
        $database->exec('BEGIN IMMEDIATE');

        $submissions = collect($forms)->map(fn (array $form, int $index) => Process::env([
            'APP_ENV' => 'testing',
            'DB_CONNECTION' => 'sqlite',
            'DB_DATABASE' => "{$this->folder}/database.sqlite",
            'SESSION_DRIVER' => 'array',
            'CACHE_STORE' => 'array',
        ])->timeout(30)->start([PHP_BINARY, base_path('tests/Support/submit-request.php'), $path, json_encode($form), "{$this->folder}/ready-{$index}"]));

        $deadline = microtime(true) + 20;
        while (! $submissions->keys()->every(fn (int $index) => File::exists("{$this->folder}/ready-{$index}"))) {
            if (microtime(true) > $deadline) {
                $database->exec('ROLLBACK');

                throw new RuntimeException('Every submission should be about to write: '.$submissions->map(fn ($submission) => $submission->output().$submission->errorOutput())->implode("\n"));
            }

            Sleep::for(10)->milliseconds();
        }

        $database->exec('COMMIT');

        return $submissions->map(function ($submission): array {
            $result = $submission->wait();

            return json_decode($result->output(), true) ?? throw new RuntimeException($result->output().$result->errorOutput());
        });
    }

    /**
     * Delete the shared database.
     */
    public function cleanUp(): void
    {
        DB::purge('shared');
        File::deleteDirectory($this->folder);
    }
}
