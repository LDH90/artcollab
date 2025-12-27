@extends('layouts.app')

@section('title', 'Pricing | Seawear Studio')

@section('content')
<!-- Hero Section -->
<section class="bg-gray-900 text-white py-20 px-6">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="text-5xl font-bold mb-6 font-playfair">Pricing</h1>
        <p class="text-xl">Transparent and flexible pricing for all your custom apparel needs</p>
    </div>
</section>

<!-- Introduction Section -->
<section class="py-16 px-6 bg-white">
    <div class="max-w-5xl mx-auto">
        <div class="bg-gray-50 p-8 rounded-lg border border-gray-200 mb-12">
            <h2 class="text-3xl font-bold mb-4 text-gray-900">How Much Does T-Shirt Printing Cost?</h2>
            <p class="text-gray-700 leading-relaxed mb-4">
                The costs depend on three factors: the product price, the print price, and the number of products. Price is calculated by adding the product price and the number of designs and the sizes of the logo (big logo, small logo). We charge a fixed printing price per size.
            </p>
            <p class="text-gray-700 leading-relaxed">
                It doesn't matter how many colors and designs you choose or whether you personalize each item with names & numbers. For elaborate processes such as embroidery there are one-time additional costs for preparation.
            </p>
        </div>

        <div class="bg-blue-50 p-6 rounded-lg border border-blue-200 mb-12">
            <h3 class="text-2xl font-bold mb-4 text-blue-900">💰 Seawear Studio Volume Discount</h3>
            <p class="text-blue-800 text-lg font-semibold mb-3">The more you order, the bigger the discount!</p>
            <ul class="text-blue-700 space-y-2 text-base">
                <li>✓ Starting with 8+ items: <strong>10% discount</strong></li>
                <li>✓ 20+ items: <strong>20% discount</strong></li>
                <li>✓ 50+ items: <strong>30% discount</strong></li>
                <li>✓ 100+ items: <strong>Up to 40% off!</strong></li>
            </ul>
            <p class="text-blue-700 mt-4 italic">The more items, the better the price. Combine different styles for more discount!</p>
        </div>
    </div>
</section>

<!-- Pricing Table Section -->
<section class="py-20 px-6 bg-gray-50">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-16 text-gray-900 font-playfair">Product Pricing</h2>

        <!-- T-Shirts -->
        <div class="mb-12">
            <h3 class="text-2xl font-bold mb-6 text-gray-800 border-b-4 border-gray-900 pb-3">👕 T-Shirts</h3>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-900 text-white">
                            <th class="px-6 py-4 text-left font-semibold">Product</th>
                            <th class="px-6 py-4 text-left font-semibold">Base Price</th>
                            <th class="px-6 py-4 text-left font-semibold">Small Logo</th>
                            <th class="px-6 py-4 text-left font-semibold">Big Logo</th>
                            <th class="px-6 py-4 text-center font-semibold">Total From</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-semibold text-gray-800">Short Sleeve Cotton T-Shirt</td>
                            <td class="px-6 py-4 text-gray-700">35 DT</td>
                            <td class="px-6 py-4 text-gray-700">+10 DT</td>
                            <td class="px-6 py-4 text-gray-700">+20 DT</td>
                            <td class="px-6 py-4 text-center font-bold text-lg text-blue-600">60 DT</td>
                        </tr>
                        <tr class="bg-gray-50 hover:bg-gray-100 transition">
                            <td class="px-6 py-4 font-semibold text-gray-800">Long Sleeve Cotton T-Shirt</td>
                            <td class="px-6 py-4 text-gray-700">40 DT</td>
                            <td class="px-6 py-4 text-gray-700">+10 DT</td>
                            <td class="px-6 py-4 text-gray-700">+20 DT</td>
                            <td class="px-6 py-4 text-center font-bold text-lg text-blue-600">65 DT</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Polo Shirts -->
        <div class="mb-12">
            <h3 class="text-2xl font-bold mb-6 text-gray-800 border-b-4 border-gray-900 pb-3">Polo Shirts</h3>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-900 text-white">
                            <th class="px-6 py-4 text-left font-semibold">Product</th>
                            <th class="px-6 py-4 text-left font-semibold">Base Price</th>
                            <th class="px-6 py-4 text-left font-semibold">Small Logo</th>
                            <th class="px-6 py-4 text-left font-semibold">Big Logo</th>
                            <th class="px-6 py-4 text-center font-semibold">Total From</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-semibold text-gray-800">Short Sleeve Polo</td>
                            <td class="px-6 py-4 text-gray-700">40 DT</td>
                            <td class="px-6 py-4 text-gray-700">+10 DT</td>
                            <td class="px-6 py-4 text-gray-700">+20 DT</td>
                            <td class="px-6 py-4 text-center font-bold text-lg text-blue-600">70 DT</td>
                        </tr>
                        <tr class="bg-gray-50 hover:bg-gray-100 transition">
                            <td class="px-6 py-4 font-semibold text-gray-800">Long Sleeve Polo</td>
                            <td class="px-6 py-4 text-gray-700">45 DT</td>
                            <td class="px-6 py-4 text-gray-700">+10 DT</td>
                            <td class="px-6 py-4 text-gray-700">+20 DT</td>
                            <td class="px-6 py-4 text-center font-bold text-lg text-blue-600">75 DT</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Other Apparel -->
        <div class="mb-12">
            <h3 class="text-2xl font-bold mb-6 text-gray-800 border-b-4 border-gray-900 pb-3">🧥 Other Apparel</h3>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-900 text-white">
                            <th class="px-6 py-4 text-left font-semibold">Product</th>
                            <th class="px-6 py-4 text-left font-semibold">Base Price</th>
                            <th class="px-6 py-4 text-left font-semibold">Small Logo</th>
                            <th class="px-6 py-4 text-left font-semibold">Big Logo</th>
                            <th class="px-6 py-4 text-center font-semibold">Total From</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-semibold text-gray-800">Heavy Sweater (Winter Quality)</td>
                            <td class="px-6 py-4 text-gray-700">50 DT</td>
                            <td class="px-6 py-4 text-gray-700">+10 DT</td>
                            <td class="px-6 py-4 text-gray-700">+20 DT</td>
                            <td class="px-6 py-4 text-center font-bold text-lg text-blue-600">80 DT</td>
                        </tr>
                        <tr class="bg-gray-50 hover:bg-gray-100 transition">
                            <td class="px-6 py-4 font-semibold text-gray-800">Hoodie</td>
                            <td class="px-6 py-4 text-gray-700">55 DT</td>
                            <td class="px-6 py-4 text-gray-700">+10 DT</td>
                            <td class="px-6 py-4 text-gray-700">+20 DT</td>
                            <td class="px-6 py-4 text-center font-bold text-lg text-blue-600">85 DT</td>
                        </tr>
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-semibold text-gray-800">Baseball Cap</td>
                            <td class="px-6 py-4 text-gray-700">45 DT</td>
                            <td class="px-6 py-4 text-gray-700 text-center">—</td>
                            <td class="px-6 py-4">
                                <div class="text-sm">
                                    <div>Print: +20 DT</div>
                                    <div>Embroidery: +20 DT</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center font-bold text-lg text-blue-600">65 DT</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Important Notes -->
        <div class="bg-yellow-50 p-6 rounded-lg border-l-4 border-yellow-400">
            <h3 class="text-lg font-bold text-yellow-900 mb-3">📌 Important Notes</h3>
            <ul class="text-yellow-800 space-y-2">
                <li>✓ Prices may vary depending on quantity and customization details</li>
                <li>✓ We offer volume discounts for bulk orders (10% - 40% off)</li>
                <li>✓ Embroidery requires one-time preparation costs</li>
                <li>✓ Combine different styles and colors for additional discounts</li>
                <li>✓ Contact us for a custom quote on large orders</li>
            </ul>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gray-900 text-white py-16 px-6">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl font-bold mb-6">Ready to Order?</h2>
        <p class="text-lg mb-8">Get in touch with us today to discuss your custom apparel project and receive a personalized quote</p>
        <a href="{{ route('contact') }}" class="bg-white text-gray-900 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            Contact Us Now
        </a>
    </div>
</section>

@endsection
