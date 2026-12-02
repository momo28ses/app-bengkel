<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bengkel.id'],
            [
                'name' => 'Hendra Wijaya',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir1@bengkel.id'],
            [
                'name' => 'Rina Kartika',
                'password' => Hash::make('password'),
                'role' => 'kasir',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir2@bengkel.id'],
            [
                'name' => 'Dimas Pratama',
                'password' => Hash::make('password'),
                'role' => 'kasir',
            ]
        );
    }
}