<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->latest()->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        $modules = Module::all();
        return view('users.create', compact('roles', 'modules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role'     => 'required|exists:roles,id',
            'status'   => 'nullable|boolean',
            'modules'  => 'nullable|array',
            'modules.*' => 'exists:modules,id',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'status'   => $request->has('status') ? 1 : 0,
        ]);

        if ($request->has('role')) {
            $user->roles()->sync([$request->role]);
        }

        if ($request->has('modules')) {
            $user->modules()->sync($request->modules);
        }

        return redirect()->route('admin.users.index')->with('success', 'User created successfully');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $modules = Module::all();
        $userRoles = $user->roles->pluck('id')->toArray();
        $userModules = $user->modules->pluck('id')->toArray();
        return view('users.edit', compact('user', 'roles', 'modules', 'userRoles', 'userModules'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $user->id,
            'role'   => 'required|exists:roles,id',
            'status' => 'nullable|boolean',
            'modules'  => 'nullable|array',
            'modules.*' => 'exists:modules,id',
        ]);

        $user->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'status' => $request->has('status') ? 1 : 0,
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:6|confirmed'
            ]);

            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        if ($request->has('role')) {
            $user->roles()->sync([$request->role]);
        } else {
            $user->roles()->detach();
        }

        $user->modules()->sync($request->modules ?? []);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully');
    }

    public function destroy(User $user)
    {
        // Prevent deleting self
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')->with('error', 'You cannot delete yourself');
        }

        $user->roles()->detach();
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully');
    }

    public function toggleStatus(User $user)
    {
        // Prevent disabling self
        if (auth()->id() === $user->id) {
            return response()->json(['success' => false, 'message' => 'You cannot disable yourself']);
        }

        $user->status = !$user->status;
        $user->save();

        return response()->json(['success' => true, 'status' => $user->status]);
    }
}
