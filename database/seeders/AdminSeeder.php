<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Администратор',
                'email' => 'admin@example.com',
                'password_hash' => Hash::make('Admin12345!'),
                'role' => 'admin',
            ]
        );
    }
}
