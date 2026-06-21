<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleAccessController extends Controller
{
    /**
     * Display a grid of users and their module access.
     */
    public function index()
    {
        // Only show users who are NOT admins, or all users? 
        // Usually, admins have access to everything, but lets show all for transparency.
        $users = User::with('modules', 'roles')->latest()->get();
        $modules = Module::all()->groupBy('category');
        
        return view('admin.module-access.index', compact('users', 'modules'));
    }

    /**
     * Update module access for a specific user via AJAX.
     */
    public function update(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'module_id' => 'required|exists:modules,id',
            'access' => 'required|boolean'
        ]);

        $user = User::findOrFail($request->user_id);
        
        if ($request->access) {
            $user->modules()->syncWithoutDetaching([$request->module_id]);
        } else {
            $user->modules()->detach($request->module_id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Module access updated successfully.'
        ]);
    }

    /**
     * Bulk update modules for a user.
     */
    public function bulkUpdate(Request $request, User $user)
    {
        $request->validate([
            'modules' => 'nullable|array',
            'modules.*' => 'exists:modules,id'
        ]);

        $user->modules()->sync($request->modules ?? []);

        return redirect()->back()->with('success', "Module access updated for {$user->name}");
    }
}
