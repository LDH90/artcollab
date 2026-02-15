<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Seawear Studio')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
</head>
<body class="font-poppins bg-white text-gray-800">
    <!-- Navigation -->
    <nav class="fixed w-full top-0 z-50 bg-gray-900 shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-2 flex justify-between items-center" style="height: 72px;">
            <a href="{{ route('home') }}" class="flex items-center gap-2" style="color: #F5D5B8;">
                <img src="{{ asset('seawear_logo_white.svg') }}" alt="Seawear Studio Logo" class="h-32 w-32" />
            </a>
            <ul class="hidden md:flex space-x-8">
                <li><a href="{{ route('home') }}" class="transition-all duration-300 pb-2 border-b-2 border-transparent" style="color: #F5D5B8;" onmouseover="this.style.borderBottomColor='#F5D5B8'; this.style.color='#FFFFFF'; this.style.textShadow='0 0 10px rgba(245,213,184,0.5)'; this.style.transform='scale(1.1)';" onmouseout="this.style.borderBottomColor='transparent'; this.style.color='#F5D5B8'; this.style.textShadow='none'; this.style.transform='scale(1)';">Home</a></li>
                <li><a href="{{ route('services') }}" class="transition-all duration-300 pb-2 border-b-2 border-transparent" style="color: #F5D5B8;" onmouseover="this.style.borderBottomColor='#F5D5B8'; this.style.color='#FFFFFF'; this.style.textShadow='0 0 10px rgba(245,213,184,0.5)'; this.style.transform='scale(1.1)';" onmouseout="this.style.borderBottomColor='transparent'; this.style.color='#F5D5B8'; this.style.textShadow='none'; this.style.transform='scale(1)';">Services</a></li>
                <li><a href="{{ route('products') }}" class="transition-all duration-300 pb-2 border-b-2 border-transparent" style="color: #F5D5B8;" onmouseover="this.style.borderBottomColor='#F5D5B8'; this.style.color='#FFFFFF'; this.style.textShadow='0 0 10px rgba(245,213,184,0.5)'; this.style.transform='scale(1.1)';" onmouseout="this.style.borderBottomColor='transparent'; this.style.color='#F5D5B8'; this.style.textShadow='none'; this.style.transform='scale(1)';">Products</a></li>
                <li><a href="{{ route('contact') }}" class="transition-all duration-300 pb-2 border-b-2 border-transparent" style="color: #F5D5B8;" onmouseover="this.style.borderBottomColor='#F5D5B8'; this.style.color='#FFFFFF'; this.style.textShadow='0 0 10px rgba(245,213,184,0.5)'; this.style.transform='scale(1.1)';" onmouseout="this.style.borderBottomColor='transparent'; this.style.color='#F5D5B8'; this.style.textShadow='none'; this.style.transform='scale(1)';">Contact</a></li>
            </ul>
            <div class="md:hidden flex items-center">
                <button id="menu-btn" class="text-2xl cursor-pointer p-2" style="color: #F5D5B8;">☰</button>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-gray-800 absolute w-full top-full left-0 z-40" style="display: none;">
            <ul class="flex flex-col space-y-0 p-6">
                <li><a href="{{ route('home') }}" class="block w-full py-3 text-lg" style="color: #F5D5B8;">Home</a></li>
                <li><a href="{{ route('services') }}" class="block w-full py-3 text-lg" style="color: #F5D5B8;">Services</a></li>
                <li><a href="{{ route('products') }}" class="block w-full py-3 text-lg" style="color: #F5D5B8;">Products</a></li>
                <li><a href="{{ route('contact') }}" class="block w-full py-3 text-lg" style="color: #F5D5B8;">Contact</a></li>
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
                        <h3 class="text-xl font-bold">Seawear Studio</h3>
                    </div>
                    <p class="text-gray-400">Crafting custom marine wear inspired by the sun, salt, and sea.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-blue-400 transition">Home</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-blue-400 transition">Services</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-blue-400 transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Contact & Social</h4>
                    <p class="text-gray-400">📧 <a href="mailto:hello@seawear.studio" class="text-blue-400 hover:underline">hello@seawear.studio</a></p>
                    <p class="text-gray-400">📞 <a href="tel:+1-555-123-4567" class="text-blue-400 hover:underline">+1 (555) 123-4567</a></p>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ now()->year }} Seawear Studio. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        menuBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Toggle the display directly
            if (mobileMenu.style.display === 'none' || mobileMenu.style.display === '') {
                mobileMenu.style.display = 'block';
            } else {
                mobileMenu.style.display = 'none';
            }
        });
        
        // Close menu when clicking on a link
        const menuLinks = mobileMenu.querySelectorAll('a');
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.style.display = 'none';
            });
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (mobileMenu && !mobileMenu.contains(e.target) && !menuBtn.contains(e.target)) {
                mobileMenu.style.display = 'none';
            }
        });
    </script>

    <!-- Chat Widget -->
    @include('components.chat-widget')
</body>
</html>
