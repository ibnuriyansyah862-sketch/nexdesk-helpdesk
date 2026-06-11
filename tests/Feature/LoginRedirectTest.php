<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('redirects regular user to dashboard after login', function () {
    $user = User::factory()->create(['password' => bcrypt('password')]);

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));
});

it('redirects staff to replies index after login', function () {
    Role::create(['name' => 'staff']);

    $user = User::factory()->create(['password' => bcrypt('password')]);
    $user->assignRole('staff');

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('reply.index'));
});

it('redirects admin to replies index after login', function () {
    Role::create(['name' => 'admin']);

    $user = User::factory()->create(['password' => bcrypt('password')]);
    $user->assignRole('admin');

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('reply.index'));
});
