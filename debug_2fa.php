<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Debug\ExceptionHandler');
$kernel->bootstrap();

$user = \App\Models\User::first();
if ($user) {
    echo "User: " . $user->email . PHP_EOL;
    echo "Stored Code: " . ($user->two_factor_code ?? 'NULL') . PHP_EOL;
    echo "Expires At: " . ($user->two_factor_expires_at ? $user->two_factor_expires_at->toDateTimeString() : 'NULL') . PHP_EOL;
    echo "Is expired? " . ($user->two_factor_expires_at && $user->two_factor_expires_at < now() ? 'Yes' : 'No') . PHP_EOL;
    echo "Verification Result for '652200': " . ($user->verifyTwoFactorCode('652200') ? 'TRUE' : 'FALSE') . PHP_EOL;
} else {
    echo "No user found." . PHP_EOL;
}
