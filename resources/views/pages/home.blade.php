@extends('layouts.app')

@section('title', 'Home | Seawear Studio')

@section('content')
<!-- Hero Section with Carousel -->
<section class="relative overflow-hidden py-32 px-6" style="height: 620px; background-attachment: fixed;">
    <!-- Carousel Container -->
    <div class="absolute inset-0 overflow-hidden" style="background-attachment: fixed;">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/15 z-10"></div>
        
        <!-- Additional Dark Overlay for Shirts Image -->
        <div id="shirts-overlay" class="absolute inset-0 bg-black/30 z-10 opacity-0 transition-opacity duration-1000"></div>

        <!-- Image 2 -->
        <img id="carousel-img-1" src="/images/herobannerseawear2.jpeg" alt="Hero Banner 2" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 opacity-0">
        
                
        <!-- Image 1 -->
        <img id="carousel-img-0" src="/images/herobannerseawear.jpeg.png" alt="Hero Banner 1" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 opacity-100">
        
        
        <!-- Image 3 -->
        <img id="carousel-img-2" src="/images/combined-shirts.png" alt="Hero Banner 3" class="absolute inset-0 transition-opacity duration-1000 opacity-0" style="width: 100%; height: 100%; object-fit: contain; object-position: center; background-color: rgb(17, 24, 39);">
    </div>
    
    <!-- Content -->
    <div id="hero-content" class="absolute inset-0 flex items-center justify-center z-20">
        <div class="max-w-7xl mx-auto text-center px-6">
            <h1 id="hero-title" class="text-5xl md:text-6xl font-bold mb-6 font-playfair text-white drop-shadow-lg" style="text-shadow: 0 4px 6px rgba(0,0,0,0.5);">Function Meets Style on the Water</h1>
            <p id="hero-subtitle" class="text-xl md:text-2xl mb-8 text-white drop-shadow-lg" style="text-shadow: 0 2px 4px rgba(0,0,0,0.5);">Custom marine wear crafted for sailors, boat owners, and yacht crews</p>
            <a href="{{ route('prices') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition inline-block">
                Start Your Order
            </a>
        </div>
    </div>
    
    <!-- Carousel Indicators -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20 flex gap-2">
        <button id="dot-0" class="w-3 h-3 rounded-full transition bg-white cursor-pointer" onclick="goToSlide(0)"></button>
        <button id="dot-1" class="w-3 h-3 rounded-full transition bg-white/50 cursor-pointer" onclick="goToSlide(1)"></button>
        <button id="dot-2" class="w-3 h-3 rounded-full transition bg-white/50 cursor-pointer" onclick="goToSlide(2)"></button>
    </div>
</section>

<script>
let currentSlide = 0; // Start with first image
const totalSlides = 3;
const slideDurations = [4200, 4200, 5000]; // Image 3 (index 2) shows for 5 seconds

function showSlide(n) {
    const images = document.querySelectorAll('[id^="carousel-img-"]');
    const dots = document.querySelectorAll('[id^="dot-"]');
    const shirtsOverlay = document.getElementById('shirts-overlay');
    const heroContent = document.getElementById('hero-content');
    
    images.forEach((img, index) => {
        img.classList.remove('opacity-100');
        img.classList.add('opacity-0');
    });
    
    dots.forEach((dot, index) => {
        dot.classList.remove('bg-white');
        dot.classList.add('bg-white/50');
    });
    
    images[n].classList.remove('opacity-0');
    images[n].classList.add('opacity-100');
    dots[n].classList.remove('bg-white/50');
    dots[n].classList.add('bg-white');
    
    // Hide content for shirts image (index 2), show for others
    if (n === 2) {
        shirtsOverlay.classList.remove('opacity-0');
        shirtsOverlay.classList.add('opacity-100');
        heroContent.classList.add('opacity-0', 'pointer-events-none');
    } else {
        shirtsOverlay.classList.remove('opacity-100');
        shirtsOverlay.classList.add('opacity-0');
        heroContent.classList.remove('opacity-0', 'pointer-events-none');
    }
}

function goToSlide(n) {
    currentSlide = n;
    showSlide(currentSlide);
    scheduleNextSlide();
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    showSlide(currentSlide);
    scheduleNextSlide();
}

function scheduleNextSlide() {
    setTimeout(nextSlide, slideDurations[currentSlide]);
}

// Initialize
showSlide(currentSlide);
scheduleNextSlide();
</script>


<!-- Featured Works Section -->
<section class="py-20 px-6 bg-white">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-16 text-gray-800 font-playfair">About Us</h2>
        
        <div class="w-full">
            <!-- Single Full-Width Card -->
            <div class="bg-gray-100 rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition">
                <div class="grid md:grid-cols-2 gap-0">
                    <!-- Content -->
                    <div class="p-8 flex flex-col justify-center">
                        <h3 class="text-3xl font-bold mb-2 text-gray-800 font-playfair">Our Journey</h3>
                        <p class="text-lg text-gray-600 mb-6">Our Story of Passion, Quality, and Marine Heritage</p>
                        <p class="text-gray-700 leading-relaxed text-xl">
SeaWear Studio was created with a simple and clear purpose: to offer reliable clothing production with a strong focus on quality and detail. Born on the Mediterranean coast, and based in Sousse, Tunisia, we draw inspiration from the sea and the maritime lifestyle.
                        </p>
                    </div>
                    <!-- Image -->
                    <div class="h-[540px] overflow-hidden flex-shrink-0">
                        <img src="/images/ouer-journey.jpeg" alt="Our Journey" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Work Section -->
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
At SeaWear Studio, we design personalized marine-themed apparel for sailors, boat owners, and sea lovers. Each piece is carefully crafted with high-quality materials built to withstand sun, salt, and sea, combining functionality with style.
From essential basics to garments with custom designs and prints, we focus on clean finishes, consistent quality, and reliable results from concept to final production, ensuring every item is made to be uniquely different.   </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="bg-gray-50 py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-16 text-gray-800 font-playfair">Why Choose Seawear Studio?</h2>
        
        <div class="grid md:grid-cols-4 gap-8">
            <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
                <div class="w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full flex items-center justify-center text-3xl">🎨</div>
                <h3 class="text-2xl font-bold mb-3 text-blue-600 text-center">Custom Design</h3>
                <p class="text-gray-600 text-center leading-relaxed">Personalized designs tailored to your preferences</p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
                <div class="w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full flex items-center justify-center text-3xl">⭐</div>
                <h3 class="text-2xl font-bold mb-3 text-blue-600 text-center">Quality Crafted</h3>
                <p class="text-gray-600 text-center leading-relaxed">Premium materials and expert craftsmanship</p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
                <div class="w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full flex items-center justify-center text-3xl">⚡</div>
                <h3 class="text-2xl font-bold mb-3 text-blue-600 text-center">Fast Delivery</h3>
                <p class="text-gray-600 text-center leading-relaxed">Quick turnaround without compromising quality</p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
                <div class="w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full flex items-center justify-center text-3xl">🌊</div>
                <h3 class="text-2xl font-bold mb-3 text-blue-600 text-center">Sea-Inspired</h3>
                <p class="text-gray-600 text-center leading-relaxed">Designs inspired by sun, salt, and sea</p>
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

@endsection
