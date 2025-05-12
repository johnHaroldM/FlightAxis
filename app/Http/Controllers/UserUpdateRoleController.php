<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserUpdateRoleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $usersQuery = User::with('role');
        
        // Apply search if provided
        if ($search) {
            $usersQuery->where(function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $users = $usersQuery->paginate(10);
        $roles = Role::all();
        
        // Maintain search parameter in pagination links
        if ($search) {
            $users->appends(['search' => $search]);
        }
        
        return view('UserUpdate.index', compact('users', 'roles', 'search'));
    }

    /**
     * Update the specified user's role.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $user->role_id = $request->role_id;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User role updated successfully',
            'role_name' => $user->role ? $user->role->name : null
        ]);
    }
}