<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'manage_users',
            'manage_buildings',
            'manage_flats',
            'manage_bills',
            'manage_categories',
            'manage_tenants',
            'view_reports',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        $adminRole = Role::create(['name' => 'admin']);
        $houseOwnerRole = Role::create(['name' => 'house_owner']);
        $tenantRole = Role::create(['name' => 'tenant']);

        $adminRole->givePermissionTo(Permission::all());

        $houseOwnerRole->givePermissionTo([
            'manage_buildings',
            'manage_flats',
            'manage_bills',
            'manage_categories',
            'view_reports',
        ]);

        $tenantRole->givePermissionTo([
            'view_reports',
        ]);
    }
}
