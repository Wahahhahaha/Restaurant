<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\Auth;

class SyncEmployerRole
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->employer && $user->employer->role_id) {
                app(PermissionRegistrar::class)->forgetCachedPermissions();

                $role = Role::find($user->employer->role_id);

                if ($role && ! $user->hasRole($role->name)) {
                    $user->syncRoles([$role->name]);
                }
            }
        }

        return $next($request);
    }
}
