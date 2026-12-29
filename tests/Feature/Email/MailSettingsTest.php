<?php

/**
 * Get the mail settings as they would be read with only these environment variables set.
 *
 * @param  array<string, string>  $environment
 * @return array<string, mixed>
 */
function mailConfigWith(array $environment): array
{
    $original = $_SERVER;
    $unset = ['MAIL_MAILER' => '', 'MAIL_HOST' => '', 'MAIL_PORT' => '', 'MAIL_USERNAME' => '', 'MAIL_PASSWORD' => '', 'MAIL_FROM_ADDRESS' => '', 'MAIL_FROM_NAME' => ''];

    try {
        $_SERVER = [...$_SERVER, ...$unset, ...$environment];

        return require config_path('mail.php');
    } finally {
        $_SERVER = $original;
    }
}

test('email is sent over SMTP only once the host and the from address are both set', function (array $environment, string $mailer) {
    expect(mailConfigWith($environment)['default'])->toBe($mailer);
})->with([
    'neither' => [[], 'log'],
    'only the host' => [['MAIL_HOST' => 'smtp.example.com'], 'log'],
    'only the from address' => [['MAIL_FROM_ADDRESS' => 'planner@example.com'], 'log'],
    'both' => [['MAIL_HOST' => 'smtp.example.com', 'MAIL_FROM_ADDRESS' => 'planner@example.com'], 'smtp'],
]);

test('asking for SMTP does not turn email on before both are set', function (array $environment, string $mailer) {
    expect(mailConfigWith(['MAIL_MAILER' => 'smtp', ...$environment])['default'])->toBe($mailer);
})->with([
    'only the host' => [['MAIL_HOST' => 'smtp.example.com'], 'log'],
    'only the from address' => [['MAIL_FROM_ADDRESS' => 'planner@example.com'], 'log'],
    'both' => [['MAIL_HOST' => 'smtp.example.com', 'MAIL_FROM_ADDRESS' => 'planner@example.com'], 'smtp'],
]);

test('any other mailer that is asked for wins', function () {
    $config = mailConfigWith(['MAIL_MAILER' => 'log', 'MAIL_HOST' => 'smtp.example.com', 'MAIL_FROM_ADDRESS' => 'planner@example.com']);

    expect($config['default'])->toBe('log');
});

test('the port decides how the connection is encrypted', function (string $port, int $expectedPort, string $scheme) {
    expect(mailConfigWith(['MAIL_PORT' => $port])['mailers']['smtp'])->toMatchArray(['port' => $expectedPort, 'scheme' => $scheme]);
})->with([
    'not set' => ['', 587, 'smtp'],
    '587' => ['587', 587, 'smtp'],
    '465' => ['465', 465, 'smtps'],
]);

test('emails come from the app unless a sender name is set', function () {
    expect(mailConfigWith(['APP_NAME' => 'OptiGo Planner'])['from']['name'])->toBe('OptiGo Planner')
        ->and(mailConfigWith(['MAIL_FROM_NAME' => 'The Taylors'])['from']['name'])->toBe('The Taylors');
});

test('emails come from "OptiGo Planner" when neither the app nor the sender has a name set', function () {
    expect(mailConfigWith(['APP_NAME' => ''])['from']['name'])->toBe('OptiGo Planner');
});
