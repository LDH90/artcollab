<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Embroidery Custom Logo High Visibility Long Sleeve Shirt',
                'slug' => 'embroidery-custom-logo-high-visibility-long-sleeve-shirt',
                'price' => 25.99,
                'description' => 'Premium quality long sleeve shirt perfect for business branding',
                'short_description' => 'High visibility shirt with custom embroidery options for your logo.',
                'full_description' => 'Our premium embroidered long sleeve shirt combines comfort with professional appearance. Perfect for construction, business, and corporate events. Made with durable fabric that withstands frequent washing and maintains color vibrancy.',
                'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500&h=600&fit=crop',
                'customizable' => true,
                'active' => true,
                'sizes' => json_encode(['XS', 'S', 'M', 'L', 'XL', '2XL', '3XL']),
                'colors' => json_encode(['Black', 'White', 'Navy', 'Red', 'Orange', 'Yellow', 'Green']),
            ],
            [
                'name' => 'Custom T-Shirt with Logo Print',
                'slug' => 'custom-tshirt-logo-print',
                'price' => 12.99,
                'description' => 'Comfortable cotton t-shirt ready for custom printing',
                'short_description' => 'Versatile t-shirt perfect for branding and promotional events.',
                'full_description' => 'High-quality 100% cotton t-shirt that\'s perfect for screen printing or direct-to-garment printing. Available in multiple colors and sizes to fit your organization\'s needs.',
                'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500&h=600&fit=crop',
                'customizable' => true,
                'active' => true,
                'sizes' => json_encode(['S', 'M', 'L', 'XL', '2XL']),
                'colors' => json_encode(['White', 'Black', 'Navy', 'Gray', 'Red', 'Blue']),
            ],
            [
                'name' => 'Polo Shirt with Embroidered Logo',
                'slug' => 'polo-shirt-embroidered-logo',
                'price' => 19.99,
                'description' => 'Professional polo shirt with embroidery',
                'short_description' => 'Perfect for corporate uniforms and professional settings.',
                'full_description' => 'Elegant polo shirt crafted from premium pique cotton. Ideal for corporate branding, team uniforms, or professional events. Our embroidery service ensures your logo looks pristine.',
                'image_url' => 'https://images.unsplash.com/photo-1585399461298-87e2e1791c08?w=500&h=600&fit=crop',
                'customizable' => true,
                'active' => true,
                'sizes' => json_encode(['S', 'M', 'L', 'XL', '2XL', '3XL']),
                'colors' => json_encode(['White', 'Black', 'Navy', 'Burgundy', 'Forest Green', 'Khaki']),
            ],
            [
                'name' => 'Hoodie with Custom Embroidery',
                'slug' => 'hoodie-custom-embroidery',
                'price' => 34.99,
                'description' => 'Warm and comfortable hoodie perfect for cold weather',
                'short_description' => 'Durable hoodie with embroidery customization available.',
                'full_description' => 'Premium fleece hoodie that provides warmth without sacrificing style. Perfect for team events, corporate gifts, or promotional campaigns. Available with multiple customization options.',
                'image_url' => 'https://images.unsplash.com/photo-1556821552-7f41c5d440db?w=500&h=600&fit=crop',
                'customizable' => true,
                'active' => true,
                'sizes' => json_encode(['XS', 'S', 'M', 'L', 'XL', '2XL', '3XL']),
                'colors' => json_encode(['Black', 'Gray', 'Navy', 'White', 'Red', 'Royal Blue']),
            ],
            [
                'name' => 'Work Vest with Reflective Stripes',
                'slug' => 'work-vest-reflective-stripes',
                'price' => 22.99,
                'description' => 'Safety vest for construction and outdoor work',
                'short_description' => 'High visibility work vest with safety features.',
                'full_description' => 'ANSI/ISEA approved high visibility safety vest featuring reflective stripes for maximum visibility. Perfect for construction workers, traffic control, and outdoor laborers. Available with custom printing.',
                'image_url' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=500&h=600&fit=crop',
                'customizable' => true,
                'active' => true,
                'sizes' => json_encode(['S', 'M', 'L', 'XL', '2XL', '3XL', '4XL']),
                'colors' => json_encode(['Orange', 'Yellow', 'Lime Green']),
            ],
            [
                'name' => 'Windbreaker Jacket',
                'slug' => 'windbreaker-jacket',
                'price' => 39.99,
                'description' => 'Lightweight waterproof jacket for outdoor activities',
                'short_description' => 'Stylish windbreaker perfect for branding.',
                'full_description' => 'Durable windbreaker jacket with water-resistant coating. Features zippered pockets and an adjustable hood. Ideal for team uniforms, corporate events, or outdoor adventures.',
                'image_url' => 'https://images.unsplash.com/photo-1539533057440-7358bfed32c1?w=500&h=600&fit=crop',
                'customizable' => true,
                'active' => true,
                'sizes' => json_encode(['S', 'M', 'L', 'XL', '2XL', '3XL']),
                'colors' => json_encode(['Black', 'Navy', 'Red', 'Royal Blue', 'Green']),
            ],
        ];

        foreach ($products as $product) {
            // Télécharger et sauvegarder l'image
            $imagePath = null;
            if (isset($product['image_url'])) {
                try {
                    $imageContent = file_get_contents($product['image_url']);
                    if ($imageContent) {
                        $filename = uniqid() . '.jpg';
                        // Utiliser le bon répertoire pour le disque 'public' 
                        $storageDir = storage_path('app/public/products');
                        if (!is_dir($storageDir)) {
                            mkdir($storageDir, 0755, true);
                        }
                        file_put_contents($storageDir . '/' . $filename, $imageContent);
                        $imagePath = 'products/' . $filename;
                    }
                } catch (\Exception $e) {
                    // Si le téléchargement échoue, continuer sans image
                    \Log::error('Failed to download image: ' . $e->getMessage());
                }
            }

            // Préparer les données du produit sans image_url
            $productData = collect($product)
                ->except('image_url')
                ->toArray();
            
            if ($imagePath) {
                $productData['image'] = $imagePath;
            }

            Product::firstOrCreate(
                ['slug' => $product['slug']],
                $productData
            );
        }
    }
}
