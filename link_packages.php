<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Starting package linking process...\n";

$packages = \App\Models\Package::whereNull('receiver_id')->whereNotNull('receiver_email')->get();
echo "Found " . $packages->count() . " orphaned packages.\n";

$count = 0;
foreach ($packages as $package) {
    $user = \App\Models\User::where('email', $package->receiver_email)->first();
    if ($user) {
        $package->update(['receiver_id' => $user->id]);
        echo "Linked Pkg {$package->id} (Tracking: {$package->tracking_number}) to User {$user->id} ({$package->receiver_email})\n";
        $count++;
    } else {
        echo "No user found for Pkg {$package->id} ({$package->receiver_email})\n";
    }
}

echo "Total packages linked: $count\n";
