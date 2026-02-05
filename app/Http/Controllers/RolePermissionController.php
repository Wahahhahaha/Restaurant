<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class RolePermissionController extends Controller
{

    public function index()
    {
        if (!auth()->user()->can('access role permission') && session('levelid') != 3) {
            abort(403, 'Unauthorized');
        }

        // Rename permissions if they exist (to preserve assignments)
        $renames = [
            'access customer chat' => 'access customer service',
            'view customer chat' => 'chat customer service'
        ];

        foreach ($renames as $old => $new) {
            $p = Permission::where('name', $old)->first();
            if ($p) {
                $p->name = $new;
                $p->save();
            }
        }

        // Ensure Superadmin (ID 8) exists for legacy compatibility
        if (!Role::where('id', 8)->exists()) {
            try {
                $super = new Role();
                $super->id = 8;
                $super->name = 'Superadmin';
                $super->guard_name = 'web';
                $super->save();
                
                // Grant all permissions
                $super->syncPermissions(Permission::all());
            } catch (\Exception $e) {
                // Fallback if ID 8 is taken or error
                Role::firstOrCreate(['name' => 'Superadmin']);
            }
        } else {
             if (!Role::where('name', 'Superadmin')->exists()) {
                 Role::create(['name' => 'Superadmin']);
             }
        }

        // Define Menu Permissions
        $menuPermissions = [
            'access menu',
            'access promotion',
            'access customer order',
            'access my order',
            'access user data',
            'access activity logs',
            'access history',
            'chat customer service',
            'access report',
            'access customer service',
            'access setting',
            'access restore',
            'access role permission',
            'access backup'
        ];

        // Clean up obsolete 'view' permissions and 'manage roles'/'view dashboard'
        $obsoletePermissions = [
            'view menu', 'view promotion', 'view customer order', 'view my order',
            'view user data', 'view activity logs', 'view history',
            'view accounts', 'view monthly report', 'view daily report',
            'view pending ticket', 'access chat cs', 'view setting',
            'view restore', 'view access management', 'view backup',
            'view dashboard', 'manage roles', 'manage permissions', 'manage users',
            'view customer service',
            'create data', 'edit data', 'delete data', 'view report'
        ];
        
        Permission::whereIn('name', $obsoletePermissions)->delete();

        foreach ($menuPermissions as $permName) {
            $p = Permission::firstOrCreate(['name' => $permName]);
            
            // Auto-assign removed to allow manual control
        }

        $roles = Role::whereNotIn('name', ['chef', 'waiter', 'cashier'])->get();
        $permissions = Permission::all();

        $sys = DB::table('system')->first();


        echo view('header');
        echo view('menu',compact('sys'));
        echo view('permissionrole', compact('roles', 'permissions'));
        echo view('footer', compact('sys'));
    }

    public function update(Request $request)
    {
        if (!auth()->user()->can('access role permission') && session('levelid') != 3) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $role = Role::findOrFail($request->role_id);
        $permission = Permission::findOrFail($request->permission_id);

        if ($request->boolean('checked')) {
            $role->givePermissionTo($permission);
        } else {
            $role->revokePermissionTo($permission);
        }

        return response()->json(['success' => true]);
    }
}
