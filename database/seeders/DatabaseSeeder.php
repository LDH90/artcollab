<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user for Filament dashboard
        User::firstOrCreate(
            ['email' => 'admin@art.collab'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password123'),
            ]
        );
    }
}

