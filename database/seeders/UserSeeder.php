<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@pms.com'],
            [
                'name'              => 'Admin User',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active'         => true,
            ]
        );
        $admin->assignRole('admin');

        // Create Manager
        $manager = User::firstOrCreate(
            ['email' => 'manager@pms.com'],
            [
                'name'              => 'Manager User',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active'         => true,
            ]
        );
        $manager->assignRole('manager');

        // Create Employees
        $employees = [
            ['name' => 'Alice Employee', 'email' => 'alice@pms.com'],
            ['name' => 'Bob Employee',   'email' => 'bob@pms.com'],
            ['name' => 'Carol Employee', 'email' => 'carol@pms.com'],
        ];

        foreach ($employees as $emp) {
            $user = User::firstOrCreate(
                ['email' => $emp['email']],
                [
                    'name'              => $emp['name'],
                    'password'          => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_active'         => true,
                ]
            );
            $user->assignRole('employee');
        }
    }
}
