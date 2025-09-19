<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat beberapa admin
        User::updateOrCreate(
            ['email' => 'admin1@institusi.com'],
            [
                'name' => 'Admin 1',
                'password' => bcrypt('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin2@institusi.com'],
            [
                'name' => 'Admin 2',
                'password' => bcrypt('password123'),
                'role' => 'admin',
            ]
        );

        // Buat beberapa verifikator
        User::updateOrCreate(
            ['email' => 'verifikator1@institusi.com'],
            [
                'name' => 'Verifikator 1',
                'password' => bcrypt('password123'),
                'role' => 'verifikator',
            ]
        );

        User::updateOrCreate(
            ['email' => 'verifikator2@institusi.com'],
            [
                'name' => 'Verifikator 2',
                'password' => bcrypt('password123'),
                'role' => 'verifikator',
            ]
        );
    }
}
