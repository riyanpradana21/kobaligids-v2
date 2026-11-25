<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class RoleController extends Controller
{
    public function index(): Response
    {
        $admins = Admin::with('roles')->latest()->get();
        $roles = Role::with('permissions')->get();
        $permissions = Permission::orderBy('group')->orderBy('name')->get();

        return Inertia::render('Users/Index', [
            'admins' => $admins,
            'roles' => $roles,
            'permissions' => $permissions,
        ]);
    }

    public function storeAdmin(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:super_admin,editor',
            'is_active' => 'boolean',
        ]);

        $admin = Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        if ($roleModel = Role::where('name', $validated['role'])->first()) {
            $admin->roles()->sync([$roleModel->id]);
        }

        AuditLog::log('created', 'Admin', $admin->id, ['email' => $admin->email, 'role' => $admin->role]);

        return back()->with('success', "Administrator '{$admin->name}' created.");
    }

    public function toggleAdmin(Admin $admin)
    {
        if (auth('admin')->id() === $admin->id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $admin->update(['is_active' => !$admin->is_active]);
        AuditLog::log('toggled', 'Admin', $admin->id, ['is_active' => $admin->is_active]);

        return back()->with('success', "Administrator status updated.");
    }
}
