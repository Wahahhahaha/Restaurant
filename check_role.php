<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$roles = \Spatie\Permission\Models\Role::all();
echo "Available Roles:\n";
foreach ($roles as $role) {
    echo "- " . $role->name . " (ID: " . $role->id . ")\n";
}

$user = \App\Models\User::where('username', 'admin')->first();
if ($user) {
    echo "\nCurrent User 'admin' Roles: " . $user->getRoleNames()->implode(', ') . "\n";
}
