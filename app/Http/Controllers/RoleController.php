<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;

class RoleController extends Controller
{
    public function index() {
        $roles = Role::with('permissions')->get();
      
        return view('admin.roles.index', compact('roles'));
    }
    
    public function create() {
        $permissions = Permission::all();
        return view('admin.roles.create', compact('permissions'));
    }
    
    public function store(Request $request) {
        $role = Role::create(['name' => $request->name]);
        $role->permissions()->sync($request->permissions); // array of permission IDs
        return redirect()->route('roles.index');
    }
    
    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id); // include permissions
        $permissions = Permission::all();
        return view('admin.roles.edit', compact('role', 'permissions'));
    }
    
    
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
    
        // Optional: validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id'
        ]);
    
        // Update role name
        $role->update(['name' => $validated['name']]);
    
        // Sync permissions
        $role->permissions()->sync($validated['permissions'] ?? []);
    
        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }
    
    public function destroy($id) {
        Role::destroy($id);
        return back();
    }
}
