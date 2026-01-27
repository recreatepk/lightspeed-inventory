<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@demo.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'branch_id' => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'branch@demo.com'],
            [
                'name' => 'Branch Admin (Main)',
                'password' => Hash::make('password'),
                'role' => 'branch_admin',
                'branch_id' => 'main',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@demo.com'],
            [
                'name' => 'Staff (Main)',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'branch_id' => 'main',
            ]
        );
    }
}
