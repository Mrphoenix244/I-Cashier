<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =========================
        // RESET CACHE AWAL
        // =========================
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // =========================
        // URUTAN BENAR RBAC SYSTEM
        // =========================
        $this->call([
            PermissionSeeder::class,       // 1. buat permission dulu
            RoleSeeder::class,             // 2. buat role
            RoleHasPermissionSeeder::class, // 3. assign permission ke role
            UserSeeder::class,             // 4. assign role ke user
        ]);

        // =========================
        // FINAL RESET CACHE
        // =========================
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
