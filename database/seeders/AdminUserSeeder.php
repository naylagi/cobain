<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'nim' => 'admin123',
            'name' => 'Administrator',
            'email' => 'admin@sipesma.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'prodi' => 'Sistem Informasi'
        ]);
    }
}