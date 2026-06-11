<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DefaultUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            //admin user
        $admin = User::create([
            'name' => 'admin lan',
            'email' => 'Lanfan@gmail.com',
            'password' => Hash::make('admin1234'),
        ]);
        $admin->assignRole('admin');

        $staff = User::create([
            'name' => 'staff lan',
            'email' => 'staff@gmail.com',
            'password'=>Hash::make('staff1234'),
        ]);
        $staff->assignRole('staff');

        $user = User::create([
            'name' => 'User Lan',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user1234'),
        ]);
        $user->assignRole('user');
    }
}
