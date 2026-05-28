<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('password'),
                'unit'     => 'Tata Usaha',
                'is_active' => true,
            ]
        );
        $admin->syncRoles('Admin');

        $staf = User::firstOrCreate(
            ['email' => 'staf@example.com'],
            [
                'name'     => 'Staf Pengelola',
                'password' => Hash::make('password'),
                'unit'     => 'Tata Usaha',
                'is_active' => true,
            ]
        );
        $staf->syncRoles('Staf');

        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name'     => 'Pengguna Demo',
                'password' => Hash::make('password'),
                'unit'     => 'Seksi PAUD',
                'is_active' => true,
            ]
        );
        $user->syncRoles('User');
    }
}
