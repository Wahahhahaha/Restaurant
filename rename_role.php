<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$role = \Spatie\Permission\Models\Role::where('name', 'Superadmin')->first();
if ($role) {
    $role->name = 'Admin';
    $role->save();
    echo "Role renamed from Superadmin to Admin.\n";
} else {
    echo "Role Superadmin not found (maybe already renamed).\n";
}

$user = \App\Models\User::where('username', 'admin')->first();
if ($user) {
    // Sync roles to ensure cache is cleared and relation is updated
    $user->syncRoles(['Admin']);
    echo "User admin synced to Admin role.\n";
}
