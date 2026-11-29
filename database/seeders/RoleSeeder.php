<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = [
            'superadmin',
            'kasir',
            'manajer',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate([
                'name' => $role,
                'guard_name' => 'web',
            ]);
        }

        // AUTO ASSIGN SUPERADMIN (USER ID 1)
        $user = User::find(1);

        if ($user && !$user->hasRole('superadmin')) {
            $user->assignRole('superadmin');
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
