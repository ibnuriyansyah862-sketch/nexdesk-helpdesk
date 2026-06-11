<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $staff = Role::firstOrCreate(['name' => 'staff']);
        $user = Role::firstOrCreate(['name' => 'user']);

        $admin->syncPermissions(Permission::all());

        $staff->syncPermissions([

            //ticket
            'view-tickets',
            'delete-tickets',
            'edit-tickets',

            //reply
            'view-replies',
            'create-replies',
            'edit-replies',
            'delete-replies',

            //user
            'view-users',

            //priority
            'view-priorities',
            'edit-priorities',
        ]);

        $user->syncPermissions([
            //ticket
            'view-tickets',
            'create-tickets',

            //reply
            'view-replies',
            'create-replies',
        ]);
    }
}
