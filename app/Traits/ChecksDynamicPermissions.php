<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

trait ChecksDynamicPermissions
{
  
    protected function getCurrentUser()
    {
        $user = Auth::user();
    
        if (!$user) {
            return null;
        }
    
        // Add custom permission checking method
        $user->hasPermission = function ($perm) use ($user) {
            // Get permissions directly assigned to the user
            $userPermissions = DB::table('user_permissions')
                ->where('user_id', $user->id)
                ->pluck('name')
                ->toArray();
    
            // Get role-based permissions
            $rolePermissions = DB::table('roles_permission')
                ->join('permission', 'roles_permission.permission_id', '=', 'permission.id')
                ->where('roles_permission.role_id', $user->role_id)
                ->pluck('permission.name')
                ->toArray();
    
            // Merge and remove duplicates
            $allPermissions = array_unique(array_merge($userPermissions, $rolePermissions));
    
            return in_array($perm, $allPermissions);
        };
    
        return $user;
    }
    

protected function ensurePermission($permission)
{
    // Get the current user using Auth
    $user = $this->getCurrentUser();

    // If no user or user lacks the permission, abort with a 403 error
    if (!$user || !($user->hasPermission)($permission)) {
        abort(403, 'You do not have permission to perform this action.');
    }
}

protected function generatePermission($entity, $action)
{
    // Generate the permission string
    return "{$action}-{$entity}";
}

protected function ensureOwnerOrPermission($resource, $entity, $action)
{
    // Get the current user using Auth
    $user = $this->getCurrentUser();

    // If no user or the user is not the owner and lacks permission, abort with a 403 error
    if (
        !$user || 
        ($resource->user_id !== $user->id && 
        !($user->hasPermission)($this->generatePermission($entity, $action)))
    ) {
        abort(403, 'You do not have permission to perform this action.');
    }
}
}
