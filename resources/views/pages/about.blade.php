@extends('layouts.app')

@section('title', 'About Us | Seawear Studio')

@section('content')
<!-- Hero Section -->
<section class="bg-gray-900 text-white py-20 px-6">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="text-5xl font-bold mb-6 font-playfair">About Seawear Studio</h1>
        <p class="text-xl">Our Story of Passion, Quality, and Marine Heritage</p>
    </div>
</section>

<!-- Our Story -->
<section class="py-20 px-6 bg-white">
    <div class="max-w-5xl mx-auto">
        <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
            <div>
                <h2 class="text-4xl font-bold mb-6 text-gray-800 font-playfair">Our Journey</h2>
                <p class="text-lg text-gray-600 mb-4">

                 SeaWear Studio was created with a simple and clear purpose: to offer reliable clothing production with a strong focus on quality and detail. Born on the Mediterranean coast , and based in Sousse, Tunisia, we draw inspiration from the sea and the maritime lifestyle.
                </p>
                
            </div>
            <div class="h-96 rounded-lg overflow-hidden shadow-lg" style="background-image: url('/images/ouer-journey.jpeg'); background-size: cover; background-position: center;">
            </div>
        </div>
    </div>
</section>

<!-- Mission & Values -->
<section class="bg-gray-100 py-20 px-6">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-16 text-gray-800 font-playfair">Our Mission & Values</h2>
        
        <div class="grid md:grid-cols-2 gap-12">
            <div class="bg-white p-8 rounded-lg shadow-md">
                <h3 class="text-2xl font-bold mb-4 text-blue-600">Our Mission</h3>
                <p class="text-gray-600 leading-relaxed">
                    To design and craft exceptional marine wear that seamlessly blends function and style, inspired by the beauty and challenges of life on the water. We are committed to delivering personalized solutions that exceed our clients' expectations and become cherished pieces in their maritime adventures.
                </p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-md">
                <h3 class="text-2xl font-bold mb-4 text-blue-600">Our Values</h3>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-start">
                        <span class="text-blue-600 mr-3">✓</span>
                        <span><strong>Quality:</strong> Only the finest materials and craftsmanship</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-blue-600 mr-3">✓</span>
                        <span><strong>Integrity:</strong> Honest communication and reliable service</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-blue-600 mr-3">✓</span>
                        <span><strong>Innovation:</strong> Continuous improvement in design and materials</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-blue-600 mr-3">✓</span>
                        <span><strong>Passion:</strong> Love for the sea and dedication to our craft</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Team -->


<!-- Call to Action -->
<section class="bg-gray-900 text-white py-16 px-6">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl font-bold mb-6">Experience the Seawear Difference</h2>
        <p class="text-lg mb-8">Let's create something amazing together</p>
        <a href="{{ route('contact') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            Get in Touch
        </a>
    </div>
</section>
@endsection
