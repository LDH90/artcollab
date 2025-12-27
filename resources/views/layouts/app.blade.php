<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Seawear Studio')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
</head>
<body class="font-poppins bg-white text-gray-800">
    <!-- Navigation -->
    <nav class="fixed w-full top-0 z-50 bg-gray-900 shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-2 flex justify-between items-center overflow-hidden" style="height: 72px;">
            <a href="{{ route('home') }}" class="flex items-center gap-2" style="color: #F5D5B8;">
                <img src="{{ asset('seawear_logo_white.svg') }}" alt="Seawear Studio Logo" class="h-32 w-32" />
            </a>
            <ul class="hidden md:flex space-x-8">
                <li><a href="{{ route('home') }}" class="transition-all duration-300 pb-2 border-b-2 border-transparent" style="color: #F5D5B8;" onmouseover="this.style.borderBottomColor='#F5D5B8'; this.style.color='#FFFFFF'; this.style.textShadow='0 0 10px rgba(245,213,184,0.5)'; this.style.transform='scale(1.1)';" onmouseout="this.style.borderBottomColor='transparent'; this.style.color='#F5D5B8'; this.style.textShadow='none'; this.style.transform='scale(1)';">Home</a></li>
                <li><a href="{{ route('about') }}" class="transition-all duration-300 pb-2 border-b-2 border-transparent" style="color: #F5D5B8;" onmouseover="this.style.borderBottomColor='#F5D5B8'; this.style.color='#FFFFFF'; this.style.textShadow='0 0 10px rgba(245,213,184,0.5)'; this.style.transform='scale(1.1)';" onmouseout="this.style.borderBottomColor='transparent'; this.style.color='#F5D5B8'; this.style.textShadow='none'; this.style.transform='scale(1)';">About Us</a></li>
                <li><a href="{{ route('services') }}" class="transition-all duration-300 pb-2 border-b-2 border-transparent" style="color: #F5D5B8;" onmouseover="this.style.borderBottomColor='#F5D5B8'; this.style.color='#FFFFFF'; this.style.textShadow='0 0 10px rgba(245,213,184,0.5)'; this.style.transform='scale(1.1)';" onmouseout="this.style.borderBottomColor='transparent'; this.style.color='#F5D5B8'; this.style.textShadow='none'; this.style.transform='scale(1)';">Services</a></li>
                <li><a href="{{ route('prices') }}" class="transition-all duration-300 pb-2 border-b-2 border-transparent" style="color: #F5D5B8;" onmouseover="this.style.borderBottomColor='#F5D5B8'; this.style.color='#FFFFFF'; this.style.textShadow='0 0 10px rgba(245,213,184,0.5)'; this.style.transform='scale(1.1)';" onmouseout="this.style.borderBottomColor='transparent'; this.style.color='#F5D5B8'; this.style.textShadow='none'; this.style.transform='scale(1)';">Prices</a></li>
                <li><a href="{{ route('contact') }}" class="transition-all duration-300 pb-2 border-b-2 border-transparent" style="color: #F5D5B8;" onmouseover="this.style.borderBottomColor='#F5D5B8'; this.style.color='#FFFFFF'; this.style.textShadow='0 0 10px rgba(245,213,184,0.5)'; this.style.transform='scale(1.1)';" onmouseout="this.style.borderBottomColor='transparent'; this.style.color='#F5D5B8'; this.style.textShadow='none'; this.style.transform='scale(1)';">Contact</a></li>
            </ul>
            <div class="md:hidden">
                <button id="menu-btn" style="color: #F5D5B8;">☰</button>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-gray-800">
            <ul class="flex flex-col space-y-4 p-6">
                <li><a href="{{ route('home') }}" class="transition-all duration-300 pb-2 border-l-4 border-transparent pl-0" style="color: #F5D5B8; display: inline-block;" onmouseover="this.style.borderLeftColor='#F5D5B8'; this.style.paddingLeft='16px'; this.style.color='#FFFFFF'; this.style.textShadow='0 0 8px rgba(245,213,184,0.6)';" onmouseout="this.style.borderLeftColor='transparent'; this.style.paddingLeft='0px'; this.style.color='#F5D5B8'; this.style.textShadow='none';">Home</a></li>
                <li><a href="{{ route('about') }}" class="transition-all duration-300 pb-2 border-l-4 border-transparent pl-0" style="color: #F5D5B8; display: inline-block;" onmouseover="this.style.borderLeftColor='#F5D5B8'; this.style.paddingLeft='16px'; this.style.color='#FFFFFF'; this.style.textShadow='0 0 8px rgba(245,213,184,0.6)';" onmouseout="this.style.borderLeftColor='transparent'; this.style.paddingLeft='0px'; this.style.color='#F5D5B8'; this.style.textShadow='none';">About Us</a></li>
                <li><a href="{{ route('services') }}" class="transition-all duration-300 pb-2 border-l-4 border-transparent pl-0" style="color: #F5D5B8; display: inline-block;" onmouseover="this.style.borderLeftColor='#F5D5B8'; this.style.paddingLeft='16px'; this.style.color='#FFFFFF'; this.style.textShadow='0 0 8px rgba(245,213,184,0.6)';" onmouseout="this.style.borderLeftColor='transparent'; this.style.paddingLeft='0px'; this.style.color='#F5D5B8'; this.style.textShadow='none';">Services</a></li>
                <li><a href="{{ route('prices') }}" class="transition-all duration-300 pb-2 border-l-4 border-transparent pl-0" style="color: #F5D5B8; display: inline-block;" onmouseover="this.style.borderLeftColor='#F5D5B8'; this.style.paddingLeft='16px'; this.style.color='#FFFFFF'; this.style.textShadow='0 0 8px rgba(245,213,184,0.6)';" onmouseout="this.style.borderLeftColor='transparent'; this.style.paddingLeft='0px'; this.style.color='#F5D5B8'; this.style.textShadow='none';">Prices</a></li>
                <li><a href="{{ route('contact') }}" class="transition-all duration-300 pb-2 border-l-4 border-transparent pl-0" style="color: #F5D5B8; display: inline-block;" onmouseover="this.style.borderLeftColor='#F5D5B8'; this.style.paddingLeft='16px'; this.style.color='#FFFFFF'; this.style.textShadow='0 0 8px rgba(245,213,184,0.6)';" onmouseout="this.style.borderLeftColor='transparent'; this.style.paddingLeft='0px'; this.style.color='#F5D5B8'; this.style.textShadow='none';">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-10">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <img src="{{ asset('seawear_logo_white.svg') }}" alt="Seawear Studio Logo" class="h-8 w-8" />
                        <h3 class="text-xl font-bold">{{ \App\Models\Settings::getData('company_name') ?? 'Seawear Studio' }}</h3>
                    </div>
                    <p class="text-gray-400">Crafting custom marine wear inspired by the sun, salt, and sea.</p>
                    @if(\App\Models\Settings::getData('address'))
                        <p class="text-gray-400 mt-3">📍 {{ \App\Models\Settings::getData('address') }}</p>
                    @endif
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-blue-400 transition">Home</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-blue-400 transition">About</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-blue-400 transition">Services</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-blue-400 transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Contact & Social</h4>
                    @if(\App\Models\Settings::getData('email'))
                        <p class="text-gray-400">📧 <a href="mailto:{{ \App\Models\Settings::getData('email') }}" class="text-blue-400 hover:underline">{{ \App\Models\Settings::getData('email') }}</a></p>
                    @endif
                    @if(\App\Models\Settings::getData('phone'))
                        <p class="text-gray-400">📞 <a href="tel:{{ \App\Models\Settings::getData('phone') }}" class="text-blue-400 hover:underline">{{ \App\Models\Settings::getData('phone') }}</a></p>
                    @endif
                    
                    <!-- Social Media Links -->
                    <div class="flex gap-4 mt-4">
                        @if(\App\Models\Settings::getData('instagram'))
                            <a href="{{ \App\Models\Settings::getData('instagram') }}" target="_blank" class="text-blue-400 hover:text-blue-300 transition text-2xl">📸</a>
                        @endif
                        @if(\App\Models\Settings::getData('facebook'))
                            <a href="{{ \App\Models\Settings::getData('facebook') }}" target="_blank" class="text-blue-400 hover:text-blue-300 transition text-2xl">f</a>
                        @endif
                        @if(\App\Models\Settings::getData('twitter'))
                            <a href="{{ \App\Models\Settings::getData('twitter') }}" target="_blank" class="text-blue-400 hover:text-blue-300 transition text-2xl">𝕏</a>
                        @endif
                        @if(\App\Models\Settings::getData('linkedin'))
                            <a href="{{ \App\Models\Settings::getData('linkedin') }}" target="_blank" class="text-blue-400 hover:text-blue-300 transition text-2xl">in</a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ now()->year }} {{ \App\Models\Settings::getData('company_name') ?? 'Seawear Studio' }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>
</html>
