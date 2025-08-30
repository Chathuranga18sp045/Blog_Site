<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct()
    {
        // Ensure only admin users can access these methods
        $this->middleware('role:admin');
    }

    // Display all roles
    public function allRole()
    {
        $roles = Role::all();
        return view('admin.roles.all_roles', compact('roles'));
    }

    // Store a new role
    public function storeRole(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
        ]);

        Role::create([
            'name' => strtolower($request->name)
        ]);
        
        return redirect()->route('all.role')->with('success', 'Role created successfully.');
    }

    // Delete a role (except admin)
    public function deleteRole(Role $id)
    {
        if (strtolower($id->name) === 'admin') {
            return redirect()->back()->with('error', 'You cannot delete the admin role.');
        }
        
        $id->delete();
        return redirect()->back()->with('success', 'Role deleted successfully.');
    }

    // Show the assign permissions page for a role
    public function setPermission($id)
    {
        $role = Role::findOrFail($id);
        return view('admin.roles.assign_permission', compact('role'));
    }
}