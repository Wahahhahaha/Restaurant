<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // List permissions
        $permissions = [
            'access menu',
            'access promotion',
            'access customer order',
            'access my order',
            'access user data',
            'access activity logs',
            'access history',
            'view customer chat',
            'access report',
            'access customer chat',
            'access setting',
            'access restore',
            'access role permission',
            'access backup'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create role Admin
        $superadmin = Role::firstOrCreate(['name' => 'Admin']);

        // Assign ALL permissions to Admin
        $superadmin->givePermissionTo(Permission::all());

        // (Opsional) assign Admin ke user pertama
        $user = User::first();
        if ($user) {
            $user->assignRole('Admin');
            $user->update(['role' => 'Admin']);
        }
    }
}