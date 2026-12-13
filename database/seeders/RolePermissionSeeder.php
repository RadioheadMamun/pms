<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed the permissions and the role-to-permission matrix for this PMS.
     * Safe to run repeatedly: existing records are updated, not duplicated.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $guard = 'web';

        $permissionsByModule = [
            'dashboard' => ['view'],

            'users' => [
                'view', 'create', 'edit', 'update-password',
                'trash', 'restore', 'force-delete',
            ],

            'roles' => [
                'view', 'create', 'edit', 'delete',
                'assign-to-users', 'manage-permissions',
                'assign-extra-permissions',
            ],

            'projects' => [
                'view', 'view-all', 'view-assigned', 'create', 'edit',
                'change-status', 'update-progress', 'complete',
                'trash', 'restore', 'force-delete',
                'manage-user-access',
            ],

            'expenses' => [
                'view', 'create', 'edit', 'trash', 'restore', 'force-delete',
            ],

            'expense-categories' => [
                'view', 'create', 'edit', 'trash', 'restore', 'force-delete',
            ],

            'bill-collections' => [
                'view', 'create', 'edit', 'view-document', 'upload-document',
                'delete-document', 'print', 'trash', 'restore', 'force-delete',
            ],
        ];

        $allPermissionNames = [];

        foreach ($permissionsByModule as $module => $actions) {
            foreach ($actions as $action) {
                $name = $module . '.' . $action;
                Permission::firstOrCreate([
                    'name' => $name,
                    'guard_name' => $guard,
                ]);
                $allPermissionNames[] = $name;
            }
        }

        // Administrator receives every permission in this application.
        $administrator = Role::firstOrCreate([
            'name' => 'Administrator',
            'guard_name' => $guard,
        ]);
        $administrator->syncPermissions($allPermissionNames);

        // Project Manager: manages projects and project access, but not finance/users/roles.
        $projectManager = Role::firstOrCreate([
            'name' => 'Project Manager',
            'guard_name' => $guard,
        ]);
        $projectManager->syncPermissions([
            'dashboard.view',
            'projects.view',
            'projects.view-all',
            'projects.create',
            'projects.edit',
            'projects.change-status',
            'projects.update-progress',
            'projects.complete',
            'projects.trash',
            'projects.restore',
            'projects.force-delete',
            'projects.manage-user-access',
        ]);

        // Accountant: handles expense records, categories and bill collections.
        $accountant = Role::firstOrCreate([
            'name' => 'Accountant',
            'guard_name' => $guard,
        ]);
        $accountant->syncPermissions([
            'dashboard.view',
            'projects.view',
            'projects.view-assigned',
            'expenses.view',
            'expenses.create',
            'expenses.edit',
            'expenses.trash',
            'expenses.restore',
            'expense-categories.view',
            'expense-categories.create',
            'expense-categories.edit',
            'bill-collections.view',
            'bill-collections.create',
            'bill-collections.edit',
            'bill-collections.view-document',
            'bill-collections.upload-document',
            'bill-collections.delete-document',
            'bill-collections.print',
            'bill-collections.trash',
            'bill-collections.restore',
        ]);

        // Employee: can see the dashboard and assigned projects only.
        $employee = Role::firstOrCreate([
            'name' => 'Employee',
            'guard_name' => $guard,
        ]);
        $employee->syncPermissions([
            'dashboard.view',
            'projects.view-assigned',
        ]);

        // Optional: set ADMIN_EMAIL in .env to assign the Administrator role
        // to an existing account. No account is promoted automatically otherwise.
        $adminEmail = env('ADMIN_EMAIL');
        if (is_string($adminEmail) && $adminEmail !== '') {
            $adminUser = User::where('email', $adminEmail)->first();
            if ($adminUser) {
                $adminUser->syncRoles([$administrator]);
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
