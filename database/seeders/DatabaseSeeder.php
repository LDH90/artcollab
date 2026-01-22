<?php

namespace Database\Seeders;

use App\Models\ClientRequest;
use App\Models\Product;
use App\Models\VolumeDiscount;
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

        // Seed products
        $this->call(ProductSeeder::class);

        // Seed volume discounts
        $discounts = [
            ['min_quantity' => 8, 'max_quantity' => 19, 'discount_percent' => 10, 'label' => '8-19 Items'],
            ['min_quantity' => 20, 'max_quantity' => 49, 'discount_percent' => 20, 'label' => '20-49 Items'],
            ['min_quantity' => 50, 'max_quantity' => 99, 'discount_percent' => 30, 'label' => '50-99 Items'],
            ['min_quantity' => 100, 'max_quantity' => null, 'discount_percent' => 40, 'label' => '100+ Items'],
        ];

        foreach ($discounts as $discount) {
            VolumeDiscount::firstOrCreate(
                ['min_quantity' => $discount['min_quantity']],
                $discount
            );
        }

        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@seawear.studio'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password123'),
            ]
        );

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

