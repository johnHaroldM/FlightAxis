<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
class UserRoleController extends Controller
{
    public function index() {
        $users = User::with('role')->get();
        $roles = Role::all();
        return view('admin.users.index', compact('users', 'roles'));
    }
    
    public function update(Request $request, $id) {
        $user = User::findOrFail($id);
        $user->role_id = $request->role_id;
        $user->save();
        return back();
    }
    
}
