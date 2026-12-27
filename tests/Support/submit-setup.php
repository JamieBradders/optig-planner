<?php

/*
 * Submits setup once, in a process of its own, for tests/Feature/Setup/SimultaneousClaimTest.php.
 *
 * Usage: php submit-setup.php <email> <file to create when about to write>
 */

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

[, $email, $readyFile] = $argv;

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

DB::connection()->beforeExecuting(function (string $query) use ($readyFile): void {
    if (str_starts_with(strtolower($query), 'insert')) {
        touch($readyFile);
    }
});

$response = $kernel->handle(Request::create('/setup', 'POST', [
    'name' => 'Sam',
    'email' => $email,
    'password' => '12345678',
]));

echo json_encode([
    'status' => $response->getStatusCode(),
    'path' => parse_url((string) $response->headers->get('Location'), PHP_URL_PATH),
    'message' => session('status'),
    'signedInAs' => Auth::user()?->email,
]);
