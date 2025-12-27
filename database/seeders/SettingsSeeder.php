<?php

namespace Database\Seeders;

use App\Models\Settings;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Settings::create([
            'company_name' => 'Seawear Studio',
            'phone' => '+1 (555) 123-4567',
            'email' => 'contact@seawear.com',
            'instagram' => 'https://instagram.com/seawearstudio',
            'facebook' => 'https://facebook.com/seawearstudio',
            'twitter' => 'https://twitter.com/seawearstudio',
            'linkedin' => 'https://linkedin.com/company/seawearstudio',
            'address' => '123 Fashion Street, Design City, DC 12345',
        ]);
    }
}
