<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersRoleSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate([
            'email' => env('ADMIN_EMAIL', 'admin@localhost')
        ],[
            'name' => env('ADMIN_NAME', 'Admin'),
            'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
            'role' => 'admin'
        ]);

        User::updateOrCreate([
            'email' => env('GUDANG_EMAIL', 'gudang@localhost')
        ],[
            'name' => env('GUDANG_NAME', 'Gudang'),
            'password' => Hash::make(env('GUDANG_PASSWORD', 'password')),
            'role' => 'gudang'
        ]);
    }
}
