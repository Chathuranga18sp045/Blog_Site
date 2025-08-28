<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function __construct()
    {
        // Ensure only admin users can access these methods
        $this->middleware('role:admin');
    }

    // List all users (with roles) for admin view
    public function allUsers()
    {
        $users = User::with('roles')->get();
        // Exclude admin role from role selection when adding/updating
        $roles = Role::where('name', '!=', 'admin')->get();
        return view('admin.users.all_users', compact('users', 'roles'));
    }

    // Store a new user
    public function storeUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|exists:roles,id',
        ]);

        if ($validator->fails()) {
            // Flag to automatically open the add user modal on error
            return redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('show_add_user_modal', true);
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
        ]);

        $role = Role::findById($request->role);
        $user->assignRole($role);

        return redirect()->route('all.users')
            ->with('success', 'User created and role assigned successfully!');
    }

    // Update an existing user
    public function updateUser(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8|confirmed',
            'role'     => 'required|exists:roles,id',
        ]);

        if ($validator->fails()) {
            // Flag to automatically open the edit modal for the specific user
            return redirect()->back()
                ->withInput()
                ->withErrors($validator)
                ->with('show_edit_user_modal', $id);
        }

        $user = User::findOrFail($id);
        
        // Prevent editing admin users (security measure)
        if ($user->hasRole('admin') && !auth()->user()->hasRole('admin')) {
            return redirect()->back()->with('error', 'You cannot edit admin users.');
        }

        $user->update([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password ? bcrypt($request->password) : $user->password,
        ]);

        $role = Role::findById($request->role);
        $user->syncRoles($role);

        return redirect()->route('all.users')
            ->with('success', 'User updated and role assigned successfully!');
    }

    // Delete a user (with a safety check)
    public function deleteUser($id) 
    {
        $user = User::findOrFail($id);
            
        // Prevent deletion of an admin user
        if ($user->hasRole('admin')) {
            return redirect()->back()->with('error', 'You cannot delete an admin user.');
        }
        
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete yourself.');
        }
            
        $user->delete();
            
        return redirect()->route('all.users')->with('success', 'User deleted successfully!');
    }
}