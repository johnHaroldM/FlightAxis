<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

if (!function_exists('userHasPermission')) {
    function userHasPermission($perm)
    {
        $user = Auth::user();

        if (!$user) return false;

        // Get permissions from role
        $rolePermissions = DB::table('role_permission')
            ->join('permissions', 'role_permission.permission_id', '=', 'permissions.id')
            ->where('role_permission.role_id', $user->role_id)
            ->pluck('permissions.name')
            ->toArray();

        return in_array($perm, $rolePermissions);
    }
}
