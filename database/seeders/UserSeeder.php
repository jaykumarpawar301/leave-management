<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // 👑 Admin
    User::create([
        'name' => 'Admin',
        'email' => 'admin@gmail.com',
        'password' => Hash::make('123456'),
        'role' => 'admin',
        'status' => 'active'
    ]);

     User::create([
        'name' => 'Employee',
        'email' => 'employee@gmail.com',
        'password' => Hash::make('123456'),
        'role' => 'employee',
        'status' => 'active'
    ]);
    }
}
