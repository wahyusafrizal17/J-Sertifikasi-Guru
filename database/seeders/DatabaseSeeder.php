<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::create([
            'role'  => 'Administrator'
        ]);
        Role::create([
            'role'  => 'Kepala Sekolah'
        ]);

        User::create([
            'name'      => 'Administrator',
            'email'     => 'administrator@example.com',
            'username'  => 'administrator',
            'password'  => Hash::make('password'),
            'role_id'   => 1
        ]);
        User::create([
            'name'      => 'Kepala Sekolah',
            'email'     => 'kepalasekolah@example.com',
            'username'  => 'kepalasekolah',
            'password'  => Hash::make('password'),
            'role_id'   => 2
        ]);
    }
}
