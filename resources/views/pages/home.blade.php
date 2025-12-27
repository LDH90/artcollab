@extends('layouts.app')

@section('title', 'Home | Seawear Studio')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-blue-500 via-blue-400 to-teal-300 text-white py-32 px-6 relative overflow-hidden" style="background-image: url('https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=1600&h=800&fit=crop&q=80'); background-size: cover; background-position: center; background-attachment: fixed;">
    <!-- Overlay for better text readability -->
    <div class="absolute inset-0 bg-black/35"></div>
    <div class="max-w-7xl mx-auto text-center relative z-10">
        <h1 class="text-5xl md:text-6xl font-bold mb-6 font-playfair">Function Meets Style on the Water</h1>
        <p class="text-xl md:text-2xl mb-8">Custom marine wear crafted for sailors, boat owners, and yacht crews</p>
        <a href="{{ route('contact') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            Start Your Order
        </a>
    </div>
</section>


<!-- Featured Works Section -->
<section class="py-20 px-6 bg-white">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-16 text-gray-800 font-playfair">Our Work</h2>
        
        <div class="w-full">
            <!-- Single Full-Width Card -->
            <div class="bg-gray-100 rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition">
                <div class="grid md:grid-cols-2 gap-0">
                    <!-- Image -->
                    <div class="h-[540px] overflow-hidden flex-shrink-0">
                        <img src="/images/benouwerwork.jpeg" alt="Our Work" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                    </div>
                    <!-- Content -->
                    <div class="p-8 flex flex-col justify-center">
                        <p class="text-gray-700 leading-relaxed text-xl">
At SeaWear Studio, we create personalized marine-themed apparel for sailors, boat owners, and sea lovers. Our work includes the production of seawear and custom garments designed to meet both functional and aesthetic needs.

Each piece is carefully produced and printed using high-quality materials made to last through sun, salt, and sea. From basic essentials to customized apparel with logos and prints, we focus on clean finishes, consistent quality, and reliable results from concept to final production.                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="bg-gray-50 py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-16 text-gray-800 font-playfair">Why Choose Seawear Studio?</h2>
        
        <div class="grid md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-4xl mb-4">✨</div>
                <h3 class="text-xl font-semibold mb-2">Custom Design</h3>
                <p class="text-gray-600">Personalized designs tailored to your preferences</p>
            </div>
            <div class="text-center">
                <div class="text-4xl mb-4">🔨</div>
                <h3 class="text-xl font-semibold mb-2">Quality Crafted</h3>
                <p class="text-gray-600">Premium materials and expert craftsmanship</p>
            </div>
            <div class="text-center">
                <div class="text-4xl mb-4">💨</div>
                <h3 class="text-xl font-semibold mb-2">Fast Delivery</h3>
                <p class="text-gray-600">Quick turnaround without compromising quality</p>
            </div>
            <div class="text-center">
                <div class="text-4xl mb-4">🌍</div>
                <h3 class="text-xl font-semibold mb-2">Sea-Inspired</h3>
                <p class="text-gray-600">Designs inspired by sun, salt, and sea</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gray-900 text-white py-16 px-6 relative overflow-hidden">
    <!-- Water effect overlay -->
    <div class="absolute inset-0 opacity-20" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1200 120%22><path d=%22M0,50 Q300,20 600,50 T1200,50 L1200,120 L0,120 Z%22 fill=%22%23ffffff%22 opacity=%220.1%22/><path d=%22M0,60 Q300,40 600,60 T1200,60 L1200,120 L0,120 Z%22 fill=%22%23ffffff%22 opacity=%220.05%22/></svg>');"></div>
    <div class="max-w-4xl mx-auto text-center relative z-10">
        <h2 class="text-3xl font-bold mb-6">Ready to Create Your Custom Marine Wear?</h2>
        <p class="text-lg mb-8">Get in touch with us today for a free consultation</p>
        <a href="{{ route('contact') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            Contact Us Now
        </a>
    </div>
</section>

    <!-- Happy Customers Section -->
    <section id="customers" class="py-20 bg-white dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            @include('components.customers-section')
        </div>
    </section>

@endsection
