<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.test'],
            [
                'name' => 'Admin SUARA WARGA',
                'password' => Hash::make('Admin12345'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'warga@example.test'],
            [
                'name' => 'Masyarakat SUARA WARGA',
                'password' => Hash::make('Warga12345'),
                'role' => 'masyarakat',
            ]
        );
    }
}
