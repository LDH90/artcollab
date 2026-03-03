<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // create basic permission and role for accessing filament
        $permission = Permission::firstOrCreate(['name' => 'access filament']);
        $role = Role::firstOrCreate(['name' => 'admin'])
                    ->givePermissionTo($permission);

        // Create admin user for Filament dashboard and assign role
        $admin = User::firstOrCreate(
            ['email' => 'admin@art.collab'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password123'),
            ]
        );
        $admin->assignRole($role);

        // additional demo data
        $this->call(\Database\Seeders\ProfileValidationSeeder::class);
    }
}

