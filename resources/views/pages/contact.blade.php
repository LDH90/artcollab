@extends('layouts.app')

@section('title', 'Contact | Seawear Studio')

@section('content')
<!-- reCAPTCHA Script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<!-- Hero Section -->
<section class="bg-gray-900 text-white py-20 px-6">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="text-5xl font-bold mb-6 font-playfair">Contact Us</h1>
        <p class="text-xl">We'd love to hear from you. Reach out with your ideas and let's create something amazing.</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-20 px-6 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="grid md:grid-cols-3 gap-8 mb-16">
            <!-- Contact Info 1 -->
            <div class="bg-gray-100 p-8 rounded-lg text-center">
                <div class="text-4xl mb-4">📧</div>
                <h3 class="text-xl font-bold mb-2">Email</h3>
                <p class="text-gray-600">{{ \App\Models\Settings::getData('email') ?? 'hello@seawear.studio' }}</p>
                <p class="text-sm text-gray-500 mt-2">We typically respond within 24 hours</p>
            </div>

            <!-- Contact Info 2 -->
            <div class="bg-gray-100 p-8 rounded-lg text-center">
                <div class="text-4xl mb-4">📞</div>
                <h3 class="text-xl font-bold mb-2">Phone</h3>
                <p class="text-gray-600">{{ \App\Models\Settings::getData('phone') ?? '+1 (555) 123-4567' }}</p>
                <p class="text-sm text-gray-500 mt-2">Mon-Fri, 9 AM - 6 PM EST</p>
            </div>

            <!-- Contact Info 3 -->
            <div class="bg-gray-100 p-8 rounded-lg text-center">
                <div class="text-4xl mb-4">📍</div>
                <h3 class="text-xl font-bold mb-2">Location</h3>
                <p class="text-gray-600">{{ \App\Models\Settings::getData('company_name') ?? 'Seawear Studio' }}<br>{{ \App\Models\Settings::getData('address') ?? '123 Nautical Lane, Marina Bay, CA 90000' }}</p>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-lg p-12">
            <h2 class="text-3xl font-bold mb-8 text-gray-800">Send us a Message</h2>
            
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <h3 class="text-red-800 font-semibold mb-2">Please correct the following errors:</h3>
                    <ul class="text-red-700 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div id="success-message" class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                    <p class="text-green-800 font-semibold">✓ {{ session('success') }}</p>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const successMsg = document.getElementById('success-message');
                        if (successMsg) {
                            setTimeout(() => {
                                successMsg.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }, 100);
                        }
                    });
                </script>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Name Field -->
                    <div>
                        <label for="name" class="block text-gray-700 font-semibold mb-2">Full Name *</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200"
                            placeholder="John Doe"
                            required
                        >
                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-gray-700 font-semibold mb-2">Email Address *</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200"
                            placeholder="john@example.com"
                            required
                        >
                        @error('email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Phone Field -->
                    <div>
                        <label for="phone" class="block text-gray-700 font-semibold mb-2">Phone Number *</label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            value="{{ old('phone') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200"
                            placeholder="+1 (555) 123-4567"
                            required
                        >
                        @error('phone')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Request Type Field -->
                    <div>
                        <label for="request_type" class="block text-gray-700 font-semibold mb-2">Request Type *</label>
                        <select 
                            id="request_type" 
                            name="request_type"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200"
                            required
                        >
                            <option value="">Select a request type</option>
                            <option value="custom-design" {{ old('request_type') == 'custom-design' ? 'selected' : '' }}>Custom Design</option>
                            <option value="consultation" {{ old('request_type') == 'consultation' ? 'selected' : '' }}>Consultation</option>
                            <option value="bulk-order" {{ old('request_type') == 'bulk-order' ? 'selected' : '' }}>Bulk Order</option>
                            <option value="other" {{ old('request_type') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('request_type')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Message Field -->
                <div>
                    <label for="message" class="block text-gray-700 font-semibold mb-2">Message *</label>
                    <textarea 
                        id="message" 
                        name="message" 
                        rows="6"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-200"
                        placeholder="Tell us about your project, ideas, and requirements..."
                        required
                    >{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- reCAPTCHA -->
                <div class="flex justify-center mb-6">
                    <div class="g-recaptcha" data-sitekey="{{ \App\Models\Settings::getData('recaptcha_site_key') ?? '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI' }}"></div>
                </div>
                @error('g-recaptcha-response')
                    <p class="text-red-600 text-sm mt-1 text-center">{{ $message }}</p>
                @enderror

                <!-- Submit Button -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <p class="text-gray-500 text-sm">* Required fields</p>
                    <button 
                        type="submit"
                        class="bg-gradient-to-r from-blue-600 to-teal-500 text-white px-8 py-3 rounded-lg font-semibold hover:shadow-lg transition"
                    >
                        Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="bg-gray-50 py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-16 text-gray-800 font-playfair">Frequently Asked Questions</h2>
        
        <div class="space-y-4">
            <!-- FAQ 1 -->
            <details class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <summary class="p-6 cursor-pointer font-bold text-gray-800 flex items-center justify-between">
                    <span>How much does T-shirt printing cost?</span>
                    <span class="text-xl text-gray-500">+</span>
                </summary>
                <div class="px-6 pb-6 pt-0 text-gray-600 border-t border-gray-200">
                    <p>The costs depend on three factors: the product price, the print price, and the number of products.</p>
                </div>
            </details>

            <!-- FAQ 2 -->
            <details class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <summary class="p-6 cursor-pointer font-bold text-gray-800 flex items-center justify-between">
                    <span>How is price for my order calculated?</span>
                    <span class="text-xl text-gray-500">+</span>
                </summary>
                <div class="px-6 pb-6 pt-0 text-gray-600 border-t border-gray-200">
                    <p class="mb-3">Price is calculated by adding the product price and the number of design and the sizes of the logo (big logo, small logo). We charge a fixed printing price per size.</p>
                    <p>It doesn't matter how many colors and designs you choose or whether you personalize each item with names & numbers. For elaborate processes such as embroidery there are one-time additional costs for preparation.</p>
                </div>
            </details>

            <!-- FAQ 3 -->
            <details class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <summary class="p-6 cursor-pointer font-bold text-gray-800 flex items-center justify-between">
                    <span>Which printing methods do we use?</span>
                    <span class="text-xl text-gray-500">+</span>
                </summary>
                <div class="px-6 pb-6 pt-0 text-gray-600 border-t border-gray-200 space-y-4">
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-2">🖨️ Digital Direct Printing</h4>
                        <p class="text-sm">With digital direct printing, the design of your choice is printed directly onto the product. This print technique is the most commonly used print type because it can be used on almost any textile or accessory. It is suitable for large, colorful designs with many colors.</p>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-2">🧵 Embroidery</h4>
                        <p class="text-sm">Embroidery is a popular, traditional decoration process. Because real yarns are sewn into the fabric, your embroidered design looks particularly elegant - whether on hoodies, caps, polo shirts, or aprons. Embroidery is ideally suited for logos, lettering, or motifs with few colors.</p>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800 mb-2">✨ Flex Foil Printing</h4>
                        <p class="text-sm">Flex foil printing is a printing technique in which the motif is cut out of various foils, weeded by hand, and finally pressed onto the textile under pressure and heat. It results in a refined, high-quality print with expressive colors and a matte or slightly shiny surface, which remains even after frequent washing.</p>
                    </div>
                </div>
            </details>

            <!-- FAQ 4 -->
            <details class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <summary class="p-6 cursor-pointer font-bold text-gray-800 flex items-center justify-between">
                    <span>Which payment methods are available?</span>
                    <span class="text-xl text-gray-500">+</span>
                </summary>
                <div class="px-6 pb-6 pt-0 text-gray-600 border-t border-gray-200">
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <span class="text-blue-600 font-bold mr-3">💳</span>
                            <span>Credit/Debit Cards</span>
                        </li>
                        <li class="flex items-center">
                            <span class="text-blue-600 font-bold mr-3">🌐</span>
                            <span>Western Union</span>
                        </li>
                        <li class="flex items-center">
                            <span class="text-blue-600 font-bold mr-3">💰</span>
                            <span>Bank Transfer</span>
                        </li>
                    </ul>
                    <p class="mt-4 text-sm italic">Contact us to discuss the most convenient payment method for your order.</p>
                </div>
            </details>

            <!-- FAQ 5 -->
            <details class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <summary class="p-6 cursor-pointer font-bold text-gray-800 flex items-center justify-between">
                    <span>What do I do if I have a design suggestion or question?</span>
                    <span class="text-xl text-gray-500">+</span>
                </summary>
                <div class="px-6 pb-6 pt-0 text-gray-600 border-t border-gray-200">
                    <p class="mb-3">If you have any special wishes or ideas and if you have questions regarding a design or need a design simplified for embroidery use, we can answer all your questions regarding product sizes, design formats and print methods.</p>
                    <p class="font-semibold text-gray-700 mb-2">Just send us an email and detail your ideas:</p>
                    <p class="text-blue-600 font-semibold">{{ \App\Models\Settings::getData('email') ?? 'hello@seawear.studio' }}</p>
                </div>
            </details>

            <!-- FAQ 6 -->
            <details class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <summary class="p-6 cursor-pointer font-bold text-gray-800 flex items-center justify-between">
                    <span>Is there a discount available for larger quantities?</span>
                    <span class="text-xl text-gray-500">+</span>
                </summary>
                <div class="px-6 pb-6 pt-0 text-gray-600 border-t border-gray-200">
                    <p class="mb-3">At SeaWear Studio, we offer transparent and flexible pricing based on the type of garment and level of customization.</p>
                    <p class="mb-3"><strong>The more you order, the bigger the discount.</strong> It starts with ordering 8 items to qualify for a 10% discount and can go as high as 40% off!</p>
                    <p class="text-blue-600 italic">💡 Combine different styles for more discount.</p>
                </div>
            </details>

            <!-- FAQ 7 -->
            <details class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <summary class="p-6 cursor-pointer font-bold text-gray-800 flex items-center justify-between">
                    <span>Returns - what are the conditions?</span>
                    <span class="text-xl text-gray-500">+</span>
                </summary>
                <div class="px-6 pb-6 pt-0 text-gray-600 border-t border-gray-200">
                    <p>Should you not be completely happy with your purchase (for example, due to a flaw in the print), then we'll be glad to take it back and reimburse you or send you a new item.</p>
                </div>
            </details>

            <!-- FAQ 8 -->
            <details class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <summary class="p-6 cursor-pointer font-bold text-gray-800 flex items-center justify-between">
                    <span>How much does shipping cost?</span>
                    <span class="text-xl text-gray-500">+</span>
                </summary>
                <div class="px-6 pb-6 pt-0 text-gray-600 border-t border-gray-200">
                    <p>Shipping costs depend on the selected delivery option (standard or express) and the order quantity. At Seawear Studio, we work to offer the best delivery times and the most competitive prices for your custom products.</p>
                    <p class="mt-4 font-semibold text-gray-700">Contact us for specific shipping quotes based on your order.</p>
                </div>
            </details>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gray-900 text-white py-16 px-6">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl font-bold mb-6">Have More Questions?</h2>
        <p class="text-lg mb-8">Call us at {{ \App\Models\Settings::getData('phone') ?? '+1 (555) 123-4567' }} or email {{ \App\Models\Settings::getData('email') ?? 'hello@seawear.studio' }}</p>
    </div>
</section>

<!-- Chat Widget Robot -->
<x-chat-widget />
@endsection
