<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [

            // USERS
            'view users',
            'create users',
            'edit users',
            'delete users',

            // PRODUCTS
            'view products',
            'create products',
            'edit products',
            'delete products',

            // CATEGORIES
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',

            // CUSTOMERS
            'view customers',
            'create customers',
            'edit customers',
            'delete customers',

            // TRANSACTIONS
            'view transactions',
            'create transactions',
            'manage transactions',
            'cancel transactions',

            // REPORTS
            'view reports',
            'export reports pdf',
            'download reports',

            // DASHBOARD
            'view dashboard',
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
            ]);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
