@extends('layouts.app')

@section('title', 'Thank You | Seawear Studio')

@section('content')
<!-- Thank You Section -->
<section class="bg-gradient-to-br from-blue-600 to-blue-800 py-16 px-6">
    <div class="max-w-2xl mx-auto text-center">
      
        <!-- Success Icon -->
        <div class="mb-6 text-white">
            <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>

        <h1 class="text-4xl font-bold mb-3 font-playfair text-white">Thank You!</h1>
        <p class="text-lg mb-6 leading-relaxed text-white">
            Your request has been successfully sent. We've received your order details and will review them shortly.
        </p>

        <!-- Order Confirmation Details -->
        <div class="bg-white rounded-lg p-6 mb-6 text-left max-w-lg mx-auto border border-gray-200 shadow-lg">
            <h2 class="text-black font-bold mb-4 text-center text-lg">What happens next?</h2>
            <ul class="space-y-4">
                <li class="flex items-center gap-3">
                    <svg class="h-5 w-5 text-blue-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-sm text-black">We've sent you a confirmation email</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="h-5 w-5 text-blue-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-sm text-black">Our team will review your order in 24 hours</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="h-5 w-5 text-blue-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-sm text-black">We'll contact you with a detailed quote or confirm production</span>
                </li>
            </ul>
        </div>

        <!-- Contact Info -->
        <p class="text-sm mb-6">
            Need help? Contact us at <a href="mailto:hello@seawearstudio.com" class="underline hover:no-underline">hello@seawearstudio.com</a>
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('home') }}" class="inline-block px-6 py-2 bg-white text-blue-600 font-bold rounded-lg hover:bg-gray-100 transition text-sm">
                ← Back to Home
            </a>
            <a href="{{ route('prices') }}" class="inline-block px-6 py-2 bg-white bg-opacity-20 text-blue font-bold rounded-lg hover:bg-opacity-30 transition border border-white text-sm">
                Create Another Order
            </a>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-12 px-6 bg-white">
    <div class="max-w-3xl mx-auto">
        <h2 class="text-2xl font-bold text-black mb-8 text-center">Frequently Asked Questions</h2>
        
        <div class="space-y-4">
            <div class="bg-gray-50 p-5 rounded-lg">
                <h3 class="text-base font-semibold text-black mb-2">When will I hear back?</h3>
                <p class="text-sm text-black">
                    You'll receive a confirmation email immediately, and our team will review your order within 24 hours. We'll respond with any questions or to confirm production details.
                </p>
            </div>

            <div class="bg-gray-50 p-5 rounded-lg">
                <h3 class="text-base font-semibold text-black mb-2">Can I modify my order?</h3>
                <p class="text-sm text-black">
                    Yes! Once you receive our response, you can discuss any modifications or adjustments to your order before we begin production.
                </p>
            </div>

            <div class="bg-gray-50 p-5 rounded-lg">
                <h3 class="text-base font-semibold text-black mb-2">What's the timeline for delivery?</h3>
                <p class="text-sm text-black">
                    Production and delivery timelines depend on order complexity. We'll provide you with accurate dates once we've confirmed your specifications.
                </p>
            </div>

            <div class="bg-gray-50 p-5 rounded-lg">
                <h3 class="text-base font-semibold text-black mb-2">What if I have questions?</h3>
                <p class="text-sm text-black">
                    Feel free to reach out anytime at <a href="mailto:hello@seawearstudio.com" class="text-blue-600 hover:underline">hello@seawearstudio.com</a> or call us directly for immediate assistance.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
