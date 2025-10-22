<?php

namespace Modules\Permission\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        DB::transaction(function () {
            // Roles
            $roles = [
                'super_admin' => 'مدیر ارشد',
            ];

            foreach ($roles as $name => $label) {
                Role::query()->firstOrCreate(
                    ['name' => $name],
                    ['label' => $label, 'guard_name' => 'admin']
                );
            }

            // Permissions
            $permissions = [

            ];

            foreach ($permissions as $name => $label) {
                Permission::query()->firstOrCreate(
                    ['name' => $name],
                    ['label' => $label, 'guard_name' => 'admin']
                );
            }

            // Attach all permissions to super admin
            $superAdmin = Role::where('name', 'super_admin')->first();
            if ($superAdmin) {
                $superAdmin->syncPermissions(Permission::all());
            }
        });
    }
}
