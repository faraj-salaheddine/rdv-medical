<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Patient Test',
            'email' => 'patient@test.com',
            'password' => Hash::make('password'),
            'role' => 'patient'
        ]);

        User::create([
            'name' => 'Medecin Test',
            'email' => 'medecin@test.com',
            'password' => Hash::make('password'),
            'role' => 'medecin'
        ]);
    }
}

