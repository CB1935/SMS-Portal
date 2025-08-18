<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staff_permissions = get_customer_permission();
        $roleName = 'admin';
        $role = Role::findOrCreate($roleName);
        foreach ($staff_permissions as $staff_permission) {
            $permission = Permission::findOrCreate($staff_permission);
            $role->givePermissionTo($permission);
        }

        $customer_staff_permissions = get_customer_staff_permission();
        $roleNameCustomer = 'customer';

        $roleCustomer = Role::findOrCreate($roleNameCustomer, 'web');
        $roleCustomer->type = 'customer';
        $roleCustomer->save();

        foreach ($customer_staff_permissions as $staff_permission) {
            // Create or find permission
            $permission = Permission::findOrCreate($staff_permission, 'web');

            $permission->save();

            $roleCustomer->givePermissionTo($permission);
        }
    }
}
