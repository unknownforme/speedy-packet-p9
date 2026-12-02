<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'wa@wa.wa';

$user = \App\Models\User::where('email', $email)->first();
if ($user) {
    echo "User found: ID=" . $user->id . "\n";
} else {
    echo "User NOT found\n";
}

$packages = \App\Models\Package::where('receiver_email', $email)->get();
echo "Found " . $packages->count() . " packages with email $email\n";

foreach ($packages as $p) {
    echo "Pkg ID=" . $p->id . " | receiver_id=" . ($p->receiver_id ?? 'NULL') . " | tracking=" . $p->tracking_number . "\n";
}
