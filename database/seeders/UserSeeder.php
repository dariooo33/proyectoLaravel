<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name'     => 'Usuario1',
            'email'    => 'user1@test.com',
            'password' => Hash::make('123'),
            'role'     => 'user',
        ]);

        User::create([
            'name'     => 'Usuario2',
            'email'    => 'user2@test.com',
            'password' => Hash::make('123'),
            'role'     => 'user',
        ]);

        User::create([
            'name'     => 'Usuario3',
            'email'    => 'user3@test.com',
            'password' => Hash::make('123'),
            'role'     => 'user',
        ]);
    }
}
