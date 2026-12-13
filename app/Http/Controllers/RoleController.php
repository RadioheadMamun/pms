<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    private function clearPermissionCache(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function RoleManager()
    {
        return view('role.role-manager', [
            'users' => User::orderBy('name')->get(),
            'roles' => Role::with('permissions')->orderBy('name')->get(),
            'permissions' => Permission::orderBy('name')->get(),
        ]);
    }

    public function UserRole(Request $request)
    {
        $data = $request->validate([
            'userid' => ['required', 'integer', 'exists:users,id'],
            'rolename' => ['required', 'string', 'exists:roles,name'],
        ]);

        User::findOrFail($data['userid'])->syncRoles([$data['rolename']]);

        return back()->with('UserRoleUpdate', 'User role assigned successfully.');
    }

    public function UserRoleEdit($id)
    {
        return view('role.user-role-edit', [
            'user' => User::findOrFail($id),
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function UserRoleUpdate(Request $request)
    {
        $data = $request->validate([
            'id' => ['required', 'integer', 'exists:users,id'],
            'rolename' => ['required', 'string', 'exists:roles,name'],
        ]);

        User::findOrFail($data['id'])->syncRoles([$data['rolename']]);

        return redirect()->route('RoleManager')->with('UserRoleUpdate', 'User role updated successfully.');
    }

    public function UserExtraPermission($id)
    {
        return view('role.user-extra-permission', [
            'user' => User::findOrFail($id),
            'permissions' => Permission::orderBy('name')->get(),
        ]);
    }

    public function UserExtraPermissionUpdate(Request $request)
    {
        $data = $request->validate([
            'id' => ['required', 'integer', 'exists:users,id'],
            'permission' => ['nullable', 'array'],
            'permission.*' => ['string', 'exists:permissions,name'],
        ]);

        User::findOrFail($data['id'])->syncPermissions($data['permission'] ?? []);
        $this->clearPermissionCache();

        return redirect()->route('RoleManager')->with('UserExtraPermissionUpdate', 'Extra user permissions updated successfully.');
    }

    public function RolePermission(Request $request)
    {
        $data = $request->validate([
            'rolename' => ['required', 'string', 'exists:roles,name'],
            'permission' => ['nullable', 'array'],
            'permission.*' => ['string', 'exists:permissions,name'],
        ]);

        Role::findByName($data['rolename'], 'web')->syncPermissions($data['permission'] ?? []);
        $this->clearPermissionCache();

        return back()->with('RolePermission', 'Role permissions updated successfully.');
    }

    public function RolePermissionEdit($id)
    {
        return view('role.role-permission-edit', [
            'role' => Role::findOrFail($id),
            'permissions' => Permission::orderBy('name')->get(),
        ]);
    }

    public function RolePermissionUpdate(Request $request)
    {
        $data = $request->validate([
            'id' => ['required', 'integer', 'exists:roles,id'],
            'permission' => ['nullable', 'array'],
            'permission.*' => ['string', 'exists:permissions,name'],
        ]);

        Role::findOrFail($data['id'])->syncPermissions($data['permission'] ?? []);
        $this->clearPermissionCache();

        return redirect()->route('RoleManager')->with('RolePermissionUpdate', 'Role permissions updated successfully.');
    }

    public function AddRole(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:125', Rule::unique('roles', 'name')->where('guard_name', 'web')],
        ]);

        Role::create(['name' => $data['name'], 'guard_name' => 'web']);
        $this->clearPermissionCache();

        return back()->with('RoleAdd', 'Role created successfully.');
    }

    public function AddPermission(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:125', Rule::unique('permissions', 'name')->where('guard_name', 'web')],
        ]);

        Permission::create(['name' => $data['name'], 'guard_name' => 'web']);
        $this->clearPermissionCache();

        return back()->with('PermissionAdd', 'Permission created successfully.');
    }

    public function DeleteRole($id)
    {
        $role = Role::findOrFail($id);
        abort_if($role->name === 'Administrator', 403, 'The Administrator role cannot be deleted.');
        $role->delete();
        $this->clearPermissionCache();

        return back()->with('RoleDelete', 'Role deleted successfully.');
    }

    public function DeletePermission($id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();
        $this->clearPermissionCache();

        return back()->with('PermissionDelete', 'Permission deleted successfully.');
    }
}
