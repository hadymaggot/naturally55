<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Role::findOrCreate('Super Admin', 'web');
        $admin = Role::findOrCreate('Admin', 'web');
        $productManager = Role::findOrCreate('Product Manager', 'web');
        $user = Role::findOrCreate('User', 'web');

        $admin->givePermissionTo([
            'view-products',
            'create-products',
            'edit-products',
            'delete-products',
            'create-category',
            'edit-category',
            'delete-category',
        ]);

        $productManager->givePermissionTo([
            'create-category',
            'edit-category',
            'delete-category',
        ]);

        $user->givePermissionTo([
            'view-products',
        ]);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
