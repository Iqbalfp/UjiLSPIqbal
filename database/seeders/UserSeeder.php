<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('123456'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@test.com',
            'password' => bcrypt('123456'),
            'role' => 'petugas'
        ]);

        User::create([
            'name' => 'Staf',
            'email' => 'staf@test.com',
            'password' => bcrypt('123456'),
            'role' => 'staf'
        ]);
    }
}
