<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        // Criação dos papéis (roles)
        Role::create(['name' => 'Super Admin']);
        $admin = Role::create(['name' => 'Admin']);
        $productManager = Role::create(['name' => 'Product Manager']);
        $user = Role::create(['name' => 'User']);

      ;

        // Admin pode gerenciar usuários e produtos
        $admin->givePermissionTo([
            'create-user',
            'edit-user',
            'delete-user',
            'create-product',
            'edit-product',
            'delete-product',
        ]);

        // Product Manager pode gerenciar apenas produtos
        $productManager->givePermissionTo([
            'create-product',
            'edit-product',
            'delete-product',
        ]);

        // User pode ver o produto
        $user->givePermissionTo([
            'view-product'
        ]);

    }
}