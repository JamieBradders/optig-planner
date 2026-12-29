<?php

/*
 * Submits a form once, in a process of its own, for tests/Support/SimultaneousRequests.php.
 *
 * Usage: php submit-request.php <path> <the form's fields, as JSON> <file to create when about to write>
 */

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

[, $path, $fields, $readyFile] = $argv;

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

DB::connection()->beforeExecuting(function (string $query) use ($readyFile): void {
    if (preg_match('/^(insert|update)/i', $query) === 1) {
        touch($readyFile);
    }
});

$response = $kernel->handle(Request::create($path, 'POST', json_decode($fields, true)));

echo json_encode([
    'status' => $response->getStatusCode(),
    'path' => parse_url((string) $response->headers->get('Location'), PHP_URL_PATH),
    'message' => session('status'),
    'signedInAs' => Auth::user()?->email,
]);
