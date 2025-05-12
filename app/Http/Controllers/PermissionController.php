<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PermissionController extends Controller
{
   

    public function index() 
    {
        $permissions = Permission::all();
        $menuItems = MenuItem::whereNull('parent_id')->with('children')->orderBy('order')->get();
        $routes = $this->getAvailableRoutes();
        
        return view('admin.permissions.index', compact('permissions', 'menuItems', 'routes'));
    }

    public function store(Request $request) 
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'description' => 'nullable|string',
            'create_menu' => 'nullable|boolean',
            'menu_name' => 'required_if:create_menu,1|nullable|string|max:255',
            'menu_route' => 'nullable|string|max:255',
            'menu_parent_id' => 'nullable|exists:menu_items,id',
        ]);

        $permission = Permission::create([
            'name' => $request->name,
            'description' => $request->description ?? null,
        ]);

        if ($request->has('create_menu') && $request->create_menu) {
            MenuItem::create([
                'name' => $request->menu_name,
                'route' => $request->menu_route,
                'permission_name' => $permission->name,
                'parent_id' => $request->menu_parent_id,
                'order' => MenuItem::where('parent_id', $request->menu_parent_id)->count()
            ]);

            return back()->with('success', 'Permission and menu item created successfully.');
        }

        return back()->with('success', 'Permission created successfully.');
    }

    public function edit($id)
    {
        $permission = Permission::findOrFail($id);
        $menuItems = MenuItem::whereNull('parent_id')->with('children')->orderBy('order')->get();
        $routes = $this->getAvailableRoutes();
        $menuItem = MenuItem::where('permission_name', $permission->name)->first();
        
        return view('admin.permissions.edit', compact('permission', 'menuItems', 'routes', 'menuItem'));
    }

    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);
        $oldName = $permission->name;

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $id,
            'description' => 'nullable|string',
            'update_menu_items' => 'nullable|boolean',
        ]);

        $permission->update([
            'name' => $request->name,
            'description' => $request->description ?? null,
        ]);

        if ($request->has('update_menu_items') && $request->update_menu_items) {
            MenuItem::where('permission_name', $oldName)->update([
                'permission_name' => $permission->name
            ]);

            return back()->with('success', 'Permission and associated menu items updated successfully.');
        }

        return back()->with('success', 'Permission updated successfully.');
    }

    public function destroy($id) 
    {
        $permission = Permission::findOrFail($id);

        $menuItemsCount = MenuItem::where('permission_name', $permission->name)->count();
        if ($menuItemsCount > 0) {
            return back()->with('error', 'Cannot delete permission that is being used by ' . $menuItemsCount . ' menu item(s).');
        }

        $rolesCount = DB::table('role_permission')->where('permission_id', $id)->count();
        if ($rolesCount > 0) {
            return back()->with('error', 'Cannot delete permission that is assigned to ' . $rolesCount . ' role(s).');
        }

        $permission->delete();
        return back()->with('success', 'Permission deleted successfully.');
    }

    private function getAvailableRoutes()
    {
        return collect(Route::getRoutes())->map(function ($route) {
            return $route->getName();
        })->filter()->unique()->sort()->values()->toArray();
    }
}
