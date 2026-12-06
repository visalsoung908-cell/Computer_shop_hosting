<?php

namespace Database\Seeders;

use App\Model\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'address' => 'Phnom Penh',
            'phone' => '012345678',
            'password' => Hash::make('Admin123456'),
            'status' => 'active',
            'role' => 'admin',
        ]);

        // User
        User::create([
            'name' => 'Visal',
            'email' => 'Visal@gmail.com',
            'address' => 'Phnom Penh',
            'phone' => '012345679',
            'password' => Hash::make('Visal123456'),
            'status' => 'active',
            'role' => 'user',
        ]);
    }
}
