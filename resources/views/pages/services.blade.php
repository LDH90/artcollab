@extends('layouts.app')

@section('title', 'Services | Seawear Studio')

@section('content')
<!-- Hero Section -->
<section class="bg-gray-900 text-white py-20 px-6">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="text-5xl font-bold mb-6 font-playfair">Our Services</h1>
        <p class="text-xl">Comprehensive custom marine wear solutions for every need</p>
        <b class="text-xl mt-6 block">Bring your idea to life</b>
    </div>
</section>

<!-- Introduction Section -->
<section class="py-20 px-6 bg-gradient-to-b from-blue-50 to-white">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white p-12 rounded-xl shadow-lg border-l-4 border-blue-600">
            <p class="text-2xl font-bold text-gray-900 leading-relaxed mb-8">
                At Seawear Studio, we believe in unlimited creativity.
            </p>
            <p class="text-lg text-gray-700 leading-relaxed mb-8">
                Do you have an idea you'd like to turn into a design, or a graphic file that needs adjustment?
                Choose your product, share your vision, and let our team handle the rest.
            </p>
            <p class="text-lg text-gray-700 leading-relaxed">
                We offer a wide range of <span class="font-semibold text-blue-600">T-shirts, long-sleeve shirts, sweatshirts, hoodies, and more</span>, in various colors, sizes, and fits.
            </p>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="py-20 px-6 bg-white">
    <div class="max-w-7xl mx-auto">
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Service 1 -->
            <div class="bg-white border-l-4 border-blue-600 p-8 rounded-lg shadow-lg hover:shadow-xl transition">
                <h3 class="text-2xl font-bold mb-4 text-blue-600">Custom Design & Tailoring</h3>
                <p class="text-gray-600 mb-4">
                    Work with our design team to create unique, personalized marine wear that perfectly fits your needs and style. From concept to final product, we handle every detail.
                </p>
                <ul class="space-y-2 text-gray-600">
                    <li>✓ Initial consultation & design concepts</li>
                    <li>✓ Material selection from premium options</li>
                    <li>✓ Perfect fit measurements & tailoring</li>
                    <li>✓ Multiple revision rounds included</li>
                </ul>
            </div>

            <!-- Service 2 -->
            <div class="bg-white border-l-4 border-teal-600 p-8 rounded-lg shadow-lg hover:shadow-xl transition">
                <h3 class="text-2xl font-bold mb-4 text-teal-600">Bulk Order & Corporate Wear</h3>
                <p class="text-gray-600 mb-4">
                    Outfit your entire crew or team with custom branded marine wear. Perfect for yacht clubs, sailing teams, and corporate clients.
                </p>
                <ul class="space-y-2 text-gray-600">
                    <li>✓ Minimum order requirements</li>
                    <li>✓ Volume pricing & discounts</li>
                    <li>✓ Custom branding & embroidery</li>
                    <li>✓ Coordinated project management</li>
                </ul>
            </div>

            <!-- Service 3 -->
            <div class="bg-white border-l-4 border-cyan-600 p-8 rounded-lg shadow-lg hover:shadow-xl transition">
                <h3 class="text-2xl font-bold mb-4 text-cyan-600">Modifications & Repairs</h3>
                <p class="text-gray-600 mb-4">
                    Extend the life of your favorite marine wear with professional alterations, repairs, and customizations by our expert tailors.
                </p>
                <ul class="space-y-2 text-gray-600">
                    <li>✓ Hemming & length adjustments</li>
                    <li>✓ Zipper replacements</li>
                    <li>✓ Seam reinforcement</li>
                    <li>✓ Custom patches & embroidery</li>
                </ul>
            </div>

            <!-- Service 4 -->
            <div class="bg-white border-l-4 border-blue-400 p-8 rounded-lg shadow-lg hover:shadow-xl transition">
                <h3 class="text-2xl font-bold mb-4 text-blue-400">Consultation & Material Selection</h3>
                <p class="text-gray-600 mb-4">
                    Not sure where to start? Let our experts guide you through material options, design trends, and best practices for marine wear.
                </p>
                <ul class="space-y-2 text-gray-600">
                    <li>✓ Free initial consultation</li>
                    <li>✓ Expert recommendations</li>
                    <li>✓ Material samples & comparisons</li>
                    <li>✓ Care & maintenance advice</li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- Process Section -->
<section class="bg-gray-100 py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-16 text-gray-800 font-playfair">Our Process</h2>
        
        <div class="space-y-6">
            <!-- Step 1 -->
            <div class="flex gap-6">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-lg">1</div>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-2">Consultation</h3>
                    <p class="text-gray-600">Discuss your needs, preferences, and vision. We listen carefully to understand exactly what you're looking for.</p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="flex gap-6">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-lg">2</div>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-2">Design & Planning</h3>
                    <p class="text-gray-600">Our designers create initial concepts and present options. We refine based on your feedback until you're satisfied.</p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="flex gap-6">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-lg">3</div>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-2">Material Selection</h3>
                    <p class="text-gray-600">Choose from our curated selection of premium materials. We provide samples and expert recommendations.</p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="flex gap-6">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-lg">4</div>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-2">Production & Crafting</h3>
                    <p class="text-gray-600">Our master tailors bring your design to life with meticulous attention to every detail and stitch.</p>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="flex gap-6">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-lg">5</div>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-2">Quality Check & Delivery</h3>
                    <p class="text-gray-600">Final inspection ensures perfection. We package and deliver your custom wear with care and tracking.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gray-900 text-white py-16 px-6">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl font-bold mb-6">Ready to Get Started?</h2>
        <p class="text-lg mb-8">Contact us today to discuss your custom marine wear project</p>
        <a href="{{ route('contact') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            Request Consultation
        </a>
    </div>
</section>
@endsection
