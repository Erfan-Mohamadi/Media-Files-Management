<?php

namespace Modules\Admin\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Admin\Models\Admin;
use Modules\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Check if the admin already exists
        if (Admin::query()->where('email', 'admin@test.com')->exists()) {
            $this->command->info('Admin user already exists. Skipping seeder.');
            return;
        }

        // Get the super_admin role first
        $superAdminRole = Role::where('name', 'super_admin')->first();

        // Create the super admin
        $superAdmin = Admin::factory()->create([
            'name' => 'admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'mobile' => '0999999999',
            'role_id' => $superAdminRole?->id ?? 1,
        ]);

        // Assign the super_admin role
        $superAdmin->assignRole('super_admin');

        $this->command->info('Super admin created successfully.');
    }
}
