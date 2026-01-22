@extends('layouts.app')

@section('title', 'Products - Seawear Studio')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-50 to-white pt-20">
    <!-- Header Section -->
    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold text-gray-900 mb-4" style="font-family: 'Playfair Display', serif;">Our Products</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Discover our collection of premium custom apparel and marine-inspired wear, crafted to perfection.</p>
        </div>

        <!-- Products Grid -->
        @if($products->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-4 gap-8">
                @foreach($products as $product)
                    <a href="{{ route('products.show', $product->slug) }}" class="group cursor-pointer">
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 h-full flex flex-col">
                            <!-- Product Image -->
                            <div class="relative w-full h-80 bg-gray-200 overflow-hidden">
                                @if($product->image)
                                    @php
                                        // Construire l'URL correctement selon le format stocké
                                        if (str_starts_with($product->image, 'http')) {
                                            $imageSrc = $product->image;
                                        } else {
                                            // If the image path doesn't already start with 'products/', add it
                                            $imagePath = str_starts_with($product->image, 'products/') 
                                                ? $product->image 
                                                : 'products/' . $product->image;
                                            $imageSrc = asset('storage/' . $imagePath);
                                        }
                                    @endphp
                                    <img src="{{ $imageSrc }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" onerror="console.error('Image failed:', this.src)">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-300 to-gray-400">
                                        <span class="text-gray-600 text-lg">No Image</span>
                                    </div>
                                @endif
                                
                                <!-- Badge -->
                                @if($product->customizable)
                                    <div class="absolute top-4 right-4 bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                        Customizable
                                    </div>
                                @endif
                            </div>

                            <!-- Product Info -->
                            <div class="flex-1 p-6 flex flex-col justify-between">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">{{ $product->name }}</h3>
                                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $product->short_description ?? $product->description }}</p>
                                    
                                    <!-- Customization Info -->
                                    @if($product->sizes || $product->colors)
                                        <div class="mb-4 space-y-2">
                                            @if($product->sizes)
                                                <div class="flex items-center gap-2">
                                                    <span class="text-xs font-semibold text-gray-700">Sizes:</span>
                                                    <div class="flex gap-1 flex-wrap">
                                                        @foreach($product->sizes as $size)
                                                            <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded">{{ $size }}</span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                            
                                            @if($product->colors)
                                                <div class="flex items-center gap-2">
                                                    <span class="text-xs font-semibold text-gray-700">Colors:</span>
                                                    <div class="flex gap-1 flex-wrap">
                                                        @foreach($product->colors as $color)
                                                            <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded">{{ $color }}</span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <!-- Price and CTA -->
                                <div class="border-t pt-6 mt-4">
                                    <div class="flex justify-between items-center">
                                        <span class="text-2xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-300 font-semibold text-sm">
                                            View Details
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <p class="text-gray-600 text-lg mb-4">No products available at the moment.</p>
                <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-700 font-semibold">← Back to Home</a>
            </div>
        @endif
    </div>
</div>
@endsection
