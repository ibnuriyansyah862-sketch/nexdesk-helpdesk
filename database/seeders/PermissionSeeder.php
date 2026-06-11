<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            //user
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',

            //kategori
            'view-categories',
            'create-categories',
            'edit-categories',
            'delete-categories',

            //ticket
            'view-tickets',
            'create-tickets',
            'edit-tickets',
            'delete-tickets',

            //reply
            'view-replies',
            'create-replies',
            'edit-replies',
            'delete-replies',

            //priority
            'view-priorities',
            'edit-priorities',
        ];
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}
