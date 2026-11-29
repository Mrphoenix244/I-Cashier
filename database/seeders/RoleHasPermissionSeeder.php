<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleHasPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // SUPERADMIN FULL ACCESS
        if ($role = Role::findByName('superadmin')) {
            $role->syncPermissions(Permission::all());
        }

        // KASIR
        if ($role = Role::findByName('kasir')) {
            $role->syncPermissions([
                'view transactions',
                'create transactions',
                'manage transactions',
            ]);
        }

        // MANAJER
        if ($role = Role::findByName('manajer')) {
            $role->syncPermissions([
                'view reports',
                'export reports pdf',
                'download reports',
                'view dashboard',
            ]);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
