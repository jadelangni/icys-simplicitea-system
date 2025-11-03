<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Dashboard
            'view dashboard',
            
            // Sales Management
            'create sales',
            'view sales',
            'edit sales',
            'delete sales',
            'refund sales',
            
            // Product Management
            'create products',
            'view products',
            'edit products',
            'delete products',
            'manage categories',
            
            // Inventory Management
            'view inventory',
            'adjust inventory',
            'view inventory logs',
            
            // User Management
            'create users',
            'view users',
            'edit users',
            'delete users',
            'assign roles',
            
            // Branch Management
            'create branches',
            'view branches',
            'edit branches',
            'delete branches',
            'switch branches',
            
            // Reports
            'view sales reports',
            'view inventory reports',
            'view financial reports',
            'export reports',
            
            // Settings
            'manage settings',
            'view system logs'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        
        // Owner - Full access
        $owner = Role::create(['name' => 'Owner']);
        $owner->givePermissionTo(Permission::all());

        // Supervisor - Most access except user management and system settings
        $supervisor = Role::create(['name' => 'Supervisor']);
        $supervisor->givePermissionTo([
            'view dashboard',
            'create sales',
            'view sales',
            'edit sales',
            'delete sales',
            'refund sales',
            'create products',
            'view products',
            'edit products',
            'delete products',
            'manage categories',
            'view inventory',
            'adjust inventory',
            'view inventory logs',
            'view users',
            'view branches',
            'switch branches',
            'view sales reports',
            'view inventory reports',
            'view financial reports',
            'export reports'
        ]);

        // Cashier - Limited to sales and basic product viewing
        $cashier = Role::create(['name' => 'Cashier']);
        $cashier->givePermissionTo([
            'view dashboard',
            'create sales',
            'view sales',
            'view products',
            'view inventory',
            'switch branches'
        ]);
    }
}
