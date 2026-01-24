@extends('layouts.app')

@section('title', 'Thank You | Seawear Studio')

@section('content')
<!-- Thank You Section with Enhanced Styling -->
<section class="relative min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-slate-900 overflow-hidden pt-20">
    <!-- Animated Background Elements -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse" style="animation-delay: 2s;"></div>
    
    <div class="relative max-w-3xl mx-auto text-center px-6 py-16">
      
        <!-- Success Icon with Animation -->
        <div class="mb-8 flex justify-center">
            <div class="relative w-24 h-24 bg-gradient-to-br from-green-400 to-cyan-500 rounded-full flex items-center justify-center shadow-2xl animate-bounce" style="animation-duration: 2s;">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Main Heading -->
        <h1 class="text-6xl md:text-7xl font-bold mb-4 font-playfair text-green drop-shadow-lg">
            Thank You!
        </h1>
        
        <!-- Subheading -->
        <p class="text-xl md:text-2xl mb-8 leading-relaxed text-blue-100 max-w-2xl mx-auto">
            Your request has been successfully submitted. We've received your order details and will review them with care.
        </p>

        <!-- Order Confirmation Card -->
        <div class="bg-white bg-opacity-95 backdrop-blur rounded-2xl p-8 mb-8 text-left shadow-2xl border border-white border-opacity-20 max-w-lg mx-auto">
            <h2 class="text-2xl font-bold mb-6 text-center text-slate-900">What Happens Next?</h2>
            <ul class="space-y-4">
                <li class="flex items-start gap-4 group">
                    <div class="flex-shrink-0 pt-1">
                        <div class="flex items-center justify-center h-6 w-6 rounded-full bg-blue-500 text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">Confirmation Email Sent</p>
                        <p class="text-sm text-slate-600 mt-1">Check your inbox for a detailed confirmation of your order</p>
                    </div>
                </li>
                <li class="flex items-start gap-4 group">
                    <div class="flex-shrink-0 pt-1">
                        <div class="flex items-center justify-center h-6 w-6 rounded-full bg-blue-500 text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">Review Within 24 Hours</p>
                        <p class="text-sm text-slate-600 mt-1">Our expert team will carefully review your specifications</p>
                    </div>
                </li>
                <li class="flex items-start gap-4 group">
                    <div class="flex-shrink-0 pt-1">
                        <div class="flex items-center justify-center h-6 w-6 rounded-full bg-blue-500 text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">Personalized Quote & Timeline</p>
                        <p class="text-sm text-slate-600 mt-1">We'll contact you with a detailed quote and production schedule</p>
                    </div>
                </li>
            </ul>
        </div>

        <!-- Contact Info with Icon -->
        <div class="mb-10 p-4 bg-blue-500 bg-opacity-20 rounded-xl border border-blue-400 border-opacity-30 backdrop-blur inline-block">
            <p class="text-sm text-blue-50">
                <span class="font-semibold"> Need immediate help? </span> Contact us at 
                <a href="mailto:hello@seawearstudio.com" class="text-cyan-300 hover:text-white font-bold transition">hello@seawearstudio.com</a>
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-8 py-3 bg-white text-blue-600 font-bold rounded-lg hover:bg-blue-50 transition transform hover:scale-105 shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Home
            </a>
            <a href="{{ route('prices') }}" class="inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-cyan-400 to-blue-500 text-white font-bold rounded-lg hover:from-cyan-500 hover:to-blue-600 transition transform hover:scale-105 shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Create Another Order
            </a>
        </div>
    </div>
</section>

<!-- FAQ Section with Enhanced Styling -->
<section class="py-20 px-6 bg-slate-50">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-4 font-playfair">Frequently Asked Questions</h2>
            <p class="text-lg text-slate-600">Everything you need to know about your order</p>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
            <!-- FAQ Item 1 -->
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border-l-4 border-blue-500">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-lg bg-blue-100">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">When will I hear back?</h3>
                        <p class="text-slate-600">
                            You'll receive a confirmation email immediately, and our team will review your order within 24 hours. We'll respond with any questions or confirm production details.
                        </p>
                    </div>
                </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border-l-4 border-cyan-500">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-lg bg-cyan-100">
                            <svg class="h-6 w-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Can I modify my order?</h3>
                        <p class="text-slate-600">
                            Absolutely! Once you receive our response, you can discuss any modifications or adjustments to your order before we begin production.
                        </p>
                    </div>
                </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border-l-4 border-green-500">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-lg bg-green-100">
                            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">What's the timeline for delivery?</h3>
                        <p class="text-slate-600">
                            Production and delivery timelines depend on order complexity. We'll provide you with accurate dates once we've confirmed your specifications.
                        </p>
                    </div>
                </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border-l-4 border-orange-500">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-10 w-10 rounded-lg bg-orange-100">
                            <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.172l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">What if I have questions?</h3>
                        <p class="text-slate-600">
                            Feel free to reach out anytime at <a href="mailto:hello@seawearstudio.com" class="text-blue-600 hover:text-blue-700 font-semibold">hello@seawearstudio.com</a> or call us for immediate assistance.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
