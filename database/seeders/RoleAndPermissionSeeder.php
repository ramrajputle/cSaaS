<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            // Academic Masters
            'course-categories.view',
            'course-categories.create',
            'course-categories.edit',
            'course-categories.delete',
            
            'subjects.view',
            'subjects.create',
            'subjects.edit',
            'subjects.delete',
            
            'batch-types.view',
            'batch-types.create',
            'batch-types.edit',
            'batch-types.delete',
            
            // Regional Masters
            'states.view',
            'states.create',
            'states.edit',
            'states.delete',
            
            'cities.view',
            'cities.create',
            'cities.edit',
            'cities.delete',
            
            'currencies.view',
            'currencies.create',
            'currencies.edit',
            'currencies.delete',
            
            // Financial Masters
            'tax-slabs.view',
            'tax-slabs.create',
            'tax-slabs.edit',
            'tax-slabs.delete',
            
            'discount-categories.view',
            'discount-categories.create',
            'discount-categories.edit',
            'discount-categories.delete',
            
            'fee-heads.view',
            'fee-heads.create',
            'fee-heads.edit',
            'fee-heads.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Roles
        $superadmin = Role::firstOrCreate(['name' => 'Superadmin']);
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        Role::firstOrCreate(['name' => 'Teacher']);
        Role::firstOrCreate(['name' => 'Student']);
        Role::firstOrCreate(['name' => 'Parent']);
        Role::firstOrCreate(['name' => 'Guest']);

        // Superadmin gets all permissions (can manage for any institute)
        $superadmin->givePermissionTo($permissions);

        // Admin gets permissions only for their own institute
        $admin->givePermissionTo([
            'course-categories.view', 'course-categories.create', 'course-categories.edit', 'course-categories.delete',
            'subjects.view', 'subjects.create', 'subjects.edit', 'subjects.delete',
            'batch-types.view', 'batch-types.create', 'batch-types.edit', 'batch-types.delete',
            'tax-slabs.view', 'tax-slabs.create', 'tax-slabs.edit', 'tax-slabs.delete',
            'discount-categories.view', 'discount-categories.create', 'discount-categories.edit', 'discount-categories.delete',
            'fee-heads.view', 'fee-heads.create', 'fee-heads.edit', 'fee-heads.delete',
            // View only for regional masters
            'states.view', 'cities.view', 'currencies.view',
        ]);
    }
}
