<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DefaultUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Criando o Super Admin
        $superAdmin = User::create([
            'email' => 'super@gmail.com',
            'name' => 'Super Admin',
            'password' => Hash::make('admin1234'),
        ]);
        $superAdmin->assignRole('Super Admin');

        // Criando o Admin
        $admin = User::create([
            'email' => 'admin@gmail.com',
            'name' => 'Admin User',
            'password' => Hash::make('admin1234'),
        ]);
        $admin->assignRole('Admin');

        // Criando o Product Manager
        $productManager = User::create([
            'email' => 'manager@gmail.com',
            'name' => 'Product Manager',
            'password' => Hash::make('manager1234'),
        ]);
        $productManager->assignRole('Product Manager');

        // Criando o User normal
        $user = User::create([
            'email' => 'user@gmail.com',
            'name' => 'Example User',
            'password' => Hash::make('user1234'),
        ]);
        $user->assignRole('User');
    }
}