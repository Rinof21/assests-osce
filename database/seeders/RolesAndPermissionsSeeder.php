<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'manage-users',
            'manage-roles',
            'manage-master-data',
            'approve-loans',
            'view-audit-reports',
            'delete-records',

            'view-laptops',
            'create-laptops',
            'edit-laptops',
            'process-checkin',
            'process-checkout',
            'print-qr',
            'report-damaged',

            'view-available-laptops',
            'create-loan-request',
            'view-my-loan-history',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign created permissions
        $superAdmin = Role::create(['name' => 'Super Admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $staffIt = Role::create(['name' => 'Staff IT']);
        $staffIt->givePermissionTo([
            'view-laptops',
            'create-laptops',
            'edit-laptops',
            'process-checkin',
            'process-checkout',
            'print-qr',
            'report-damaged',
            'view-available-laptops',
            'view-my-loan-history',
        ]);

        $tendik = Role::create(['name' => 'Tendik']);
        $tendik->givePermissionTo([
            'view-available-laptops',
            'create-loan-request',
            'view-my-loan-history',
        ]);
    }
}
