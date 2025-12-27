<?php

namespace Database\Seeders;

use App\Models\ClientRequest;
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
        // Seed settings first
        $this->call(SettingsSeeder::class);

        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@seawear.studio',
            'password' => bcrypt('password123'),
        ]);

        // Create sample client requests
        ClientRequest::create([
            'name' => 'John Sailor',
            'email' => 'john@example.com',
            'phone' => '+1 (555) 123-4567',
            'message' => 'I would like to order custom windbreakers for my sailing team. We have 5 crew members and need matching designs.',
            'request_type' => 'custom-design',
            'status' => 'pending',
        ]);

        ClientRequest::create([
            'name' => 'Sarah Maritime',
            'email' => 'sarah@yachtclub.com',
            'phone' => '+1 (555) 234-5678',
            'message' => 'Interested in a consultation about marine wear options for our yacht crew. Looking for professional yet stylish solutions.',
            'request_type' => 'consultation',
            'status' => 'in_progress',
        ]);

        ClientRequest::create([
            'name' => 'Mike Boating',
            'email' => 'mike@marinebusiness.com',
            'phone' => '+1 (555) 345-6789',
            'message' => 'We need 50 units of bulk marine wear for our company uniforms. Looking for competitive pricing.',
            'request_type' => 'bulk-order',
            'status' => 'completed',
        ]);

        ClientRequest::create([
            'name' => 'Lisa Water Sports',
            'email' => 'lisa@watersports.com',
            'phone' => '+1 (555) 456-7890',
            'message' => 'Looking for custom water sports gear with our logo. We run a kayaking rental business.',
            'request_type' => 'custom-design',
            'status' => 'pending',
        ]);

        ClientRequest::create([
            'name' => 'David Ship Captain',
            'email' => 'david@shipping.com',
            'phone' => '+1 (555) 567-8901',
            'message' => 'General inquiry about your services.',
            'request_type' => 'other',
            'status' => 'pending',
        ]);
    }
}

