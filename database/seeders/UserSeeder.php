<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        /**
         * =========================
         * SUPERADMIN
         * =========================
         */
        $superadmin = User::firstOrCreate(
            ['email' => 'superadmin@icashier.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
            ]
        );

        $superadmin->syncRoles(['superadmin']);

        /**
         * =========================
         * KASIR
         * =========================
         */
        $kasir = User::firstOrCreate(
            ['email' => 'kasir@icashier.com'],
            [
                'name' => 'Kasir',
                'password' => Hash::make('password'),
            ]
        );

        $kasir->syncRoles(['kasir']);

        /**
         * =========================
         * MANAJER
         * =========================
         */
        $manajer = User::firstOrCreate(
            ['email' => 'manajer@icashier.com'],
            [
                'name' => 'Manajer',
                'password' => Hash::make('password'),
            ]
        );

        $manajer->syncRoles(['manajer']);
    }
}
