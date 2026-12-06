<?php
namespace Database\Seeders;

use App\Model\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            [
                'email' => 'admin@gmail.com',
            ],
            [
                'name' => 'Admin',
                'address' => 'Phnom Penh',
                'phone' => '012345678',
                'password' => Hash::make('Admin123456'),
                'status' => 'active',
                'role' => 'admin',
            ]
        );

        // Normal User
        User::updateOrCreate(
            [
                'email' => 'Visal@gmail.com',
            ],
            [
                'name' => 'Visal',
                'address' => 'Phnom Penh',
                'phone' => '012345679',
                'password' => Hash::make('Visal123456'),
                'status' => 'active',
                'role' => 'user',
            ]
        );
    }
}
