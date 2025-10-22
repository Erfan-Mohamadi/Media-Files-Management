<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Admin\Models\Admin;
use Modules\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SyncAdminRoles extends Command
{
    protected $signature = 'admin:sync-roles';

    protected $description = 'Sync admin roles with Spatie permissions';

    public function handle()
    {
        $this->info('Starting admin role synchronization...');

        // Clear all caches first
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        \Illuminate\Support\Facades\Cache::flush();

        $admins = Admin::whereNotNull('role_id')->get();
        $synced = 0;

        foreach ($admins as $admin) {
            $role = Role::find($admin->role_id);

            if ($role) {
                // Remove all existing roles first
                $admin->syncRoles([]);

                // Assign the new role
                $admin->assignRole($role->name);

                $this->info("Synced admin ID {$admin->id} ({$admin->name}) with role: {$role->label}");
                $synced++;
            } else {
                $this->warn("Admin ID {$admin->id} has invalid role_id: {$admin->role_id}");
            }
        }

        // Clear caches again after sync
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        Role::clearAllCaches();

        $this->info("Successfully synced {$synced} admin(s)");
        $this->info('Permission cache cleared');

        return Command::SUCCESS;
    }
}
