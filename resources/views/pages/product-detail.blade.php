@extends('layouts.app')

@section('title', $product->name . ' - Seawear Studio')

@section('content')
<div class="min-h-screen bg-white pt-20">
    <!-- Breadcrumb -->
    <div class="max-w-7xl mx-auto px-6 py-4">
        <div class="flex items-center gap-2 text-gray-600 text-sm">
            <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Home</a>
            <span>/</span>
            <a href="{{ route('products') }}" class="hover:text-blue-600 transition">Products</a>
            <span>/</span>
            <span class="text-gray-900 font-semibold">{{ $product->name }}</span>
        </div>
    </div>

    <!-- Product Detail Section -->
    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 items-start">
            
            <!-- Product Image Gallery - Takes 2 columns -->
            <div class="md:col-span-2 flex gap-4">
                <!-- Thumbnails -->
                <div class="flex flex-col gap-3 w-20">
                    @if($product->image)
                        <div class="w-20 h-24 border-2 border-gray-300 rounded cursor-pointer overflow-hidden hover:border-blue-600 transition" onclick="changeMainImage(this)">
                            @php
                                $imageSrc = str_starts_with($product->image, 'http') 
                                    ? $product->image 
                                    : asset('storage/' . $product->image);
                            @endphp
                            <img src="{{ $imageSrc }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <!-- Placeholder for additional images -->
                    @for($i = 1; $i < 5; $i++)
                        <div class="w-20 h-24 border-2 border-gray-200 rounded cursor-pointer overflow-hidden hover:border-blue-600 transition bg-gray-100" onclick="changeMainImage(this)">
                            <div class="w-full h-full flex items-center justify-center text-xs text-gray-500">Image {{ $i }}</div>
                        </div>
                    @endfor
                </div>

                <!-- Main Image -->
                <div class="flex-1">
                    @if($product->image)
                        @php
                            $imageSrc = str_starts_with($product->image, 'http') 
                                ? $product->image 
                                : asset('storage/' . $product->image);
                        @endphp
                        <img id="main-image" src="{{ $imageSrc }}" alt="{{ $product->name }}" class="w-full h-96 lg:h-[600px] object-cover rounded-lg bg-gray-100">
                    @else
                        <div class="w-full h-96 lg:h-[600px] flex items-center justify-center bg-gray-300 rounded-lg">
                            <span class="text-gray-600 text-lg">No Image Available</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Product Configuration Section -->
            <div class="md:col-span-1 flex flex-col gap-6">
                
                <!-- Product Title -->
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                    <p class="text-gray-600 text-sm">SKU: {{ $product->slug }}</p>
                </div>

                <!-- Rating Section -->
                <div class="flex items-center gap-2">
                    <div class="flex gap-1 text-orange-400">
                        <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                    </div>
                    <span class="text-sm text-gray-600">+ Thousands of happy customers</span>
                </div>

                <!-- Price Section -->
                <div class="flex items-center gap-3 pb-6 border-b">
                    <span class="text-xl text-gray-400 line-through">${{ number_format($product->price * 1.5, 2) }}</span>
                    <span class="text-3xl font-bold text-red-600">${{ number_format($product->price, 2) }}</span>
                    <span class="bg-red-600 text-white px-3 py-1 rounded font-bold text-sm">
                        -50% / Save ${{ number_format($product->price * 0.5, 2) }}
                    </span>
                </div>

                <!-- Color Selection -->
                @if($product->colors && count($product->colors) > 0)
                    <div class="pb-6 border-b">
                        <h3 class="text-sm font-bold text-gray-900 mb-3">Color: <span id="selected-color">{{ $product->colors[0] }}</span></h3>
                        <div class="flex gap-3 flex-wrap">
                            @foreach($product->colors as $color)
                                <button class="color-btn w-10 h-10 rounded-full border-3 border-gray-300 hover:border-blue-600 transition-all duration-300 relative" 
                                        style="background-color: {{ (strtolower($color) === 'white' ? '#f5f5f5' : (strtolower($color) === 'black' ? '#1a1a1a' : (strtolower($color) === 'navy' ? '#001f3f' : (strtolower($color) === 'gray' ? '#808080' : strtolower($color))))) }};"
                                        data-color="{{ $color }}"
                                        title="{{ $color }}"
                                        onclick="selectColor(this)">
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Size Selection -->
                @if($product->sizes && count($product->sizes) > 0)
                    <div class="pb-6 border-b">
                        <h3 class="text-sm font-bold text-gray-900 mb-3">Size</h3>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach($product->sizes as $size)
                                <button class="size-btn border-2 border-gray-300 rounded py-2 px-3 font-semibold text-gray-700 hover:border-blue-600 transition-all duration-300" 
                                        data-size="{{ $size }}"
                                        onclick="selectSize(this)">
                                    {{ $size }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Quantity Selection -->
                <div class="pb-6 border-b">
                    <h3 class="text-sm font-bold text-gray-900 mb-3">Quantity</h3>
                    <div class="flex items-center gap-3 max-w-xs">
                        <button class="border border-gray-300 rounded-full w-10 h-10 flex items-center justify-center hover:bg-gray-100 transition font-semibold text-lg" onclick="decreaseQuantity()">
                            −
                        </button>
                        <input type="number" id="quantity" value="1" min="1" class="flex-1 text-center border border-gray-300 rounded px-3 py-2 font-semibold" readonly>
                        <button class="border border-gray-300 rounded-full w-10 h-10 flex items-center justify-center hover:bg-gray-100 transition font-semibold text-lg" onclick="increaseQuantity()">
                            +
                        </button>
                    </div>
                </div>

                <!-- Stock Status -->
                <div class="flex items-center gap-2 text-green-600 font-semibold text-sm pb-6 border-b">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    In stock
                </div>

                <!-- Add to Cart Button -->
                <button onclick="addToCart()" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-3 px-6 rounded-lg transition-all duration-300 text-lg">
                    ADD TO CART - ${{ number_format($product->price, 2) }}
                </button>
            </div>
        </div>

        <!-- Description Section - Below the product and config - Full Width -->
        @if($product->short_description || $product->full_description)
            <div class="border-t mt-12 pt-12 col-span-full">
                @if($product->short_description)
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Description</h2>
                        <div class="text-gray-700 text-base leading-relaxed">
                            {{ $product->short_description }}
                        </div>
                    </div>
                @endif

                @if($product->full_description)
                    <div class="mt-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Product Details</h2>
                        <div class="prose max-w-none text-gray-700 leading-relaxed">
                            {!! nl2br($product->full_description) !!}
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- Related Products -->
        @php
            $relatedProducts = \App\Models\Product::where('active', true)
                ->where('id', '!=', $product->id)
                ->limit(3)
                ->get();
        @endphp
        
        @if($relatedProducts->count() > 0)
            <div class="mt-16 border-t pt-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">More Products</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($relatedProducts as $related)
                        <a href="{{ route('products.show', $related->slug) }}" class="group cursor-pointer">
                            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-all duration-300">
                                <div class="relative w-full h-64 bg-gray-200 overflow-hidden">
                                    @if($related->image)
                                        @php
                                            $relatedImageSrc = str_starts_with($related->image, 'http') 
                                                ? $related->image 
                                                : asset('storage/' . $related->image);
                                        @endphp
                                        <img src="{{ $relatedImageSrc }}" alt="{{ $related->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gray-300">
                                            <span class="text-gray-600">No Image</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $related->name }}</h3>
                                    <p class="text-2xl font-bold text-gray-900">${{ number_format($related->price, 2) }}</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function increaseQuantity() {
    document.getElementById('quantity').value = parseInt(document.getElementById('quantity').value) + 1;
}

function decreaseQuantity() {
    const current = parseInt(document.getElementById('quantity').value);
    if (current > 1) {
        document.getElementById('quantity').value = current - 1;
    }
}

function selectColor(btn) {
    // Remove selection from all color buttons
    document.querySelectorAll('.color-btn').forEach(b => {
        b.style.borderWidth = '3px';
        b.style.borderColor = '#d1d5db';
    });
    
    // Add selection to clicked button
    btn.style.borderWidth = '3px';
    btn.style.borderColor = '#2563eb';
    
    // Update displayed color name
    document.getElementById('selected-color').textContent = btn.dataset.color;
}

function selectSize(btn) {
    // Remove selection from all size buttons
    document.querySelectorAll('.size-btn').forEach(b => {
        b.style.borderWidth = '2px';
        b.style.borderColor = '#d1d5db';
        b.style.backgroundColor = 'transparent';
        b.style.color = '#374151';
    });
    
    // Add selection to clicked button
    btn.style.borderWidth = '2px';
    btn.style.borderColor = '#2563eb';
    btn.style.backgroundColor = '#2563eb';
    btn.style.color = 'white';
}

function addToCart() {
    const quantity = document.getElementById('quantity').value;
    const color = document.querySelector('.color-btn[style*="2563eb"]')?.dataset.color || 'Not selected';
    const selectedSize = document.querySelector('.size-btn[style*="2563eb"]')?.dataset.size || 'Not selected';
    
    alert(`Product added to cart!\n\nQuantity: ${quantity}\nColor: ${color}\nSize: ${selectedSize}\nPrice: ${{ $product->price }} each`);
    // TODO: Implement actual cart functionality
}
function customizeProduct() {
    alert('Customization feature coming soon!');
    // TODO: Implement customization modal or redirect to customization page
}

// Initialize first color as selected
document.addEventListener('DOMContentLoaded', function() {
    const firstColorBtn = document.querySelector('.color-btn');
    if (firstColorBtn) {
        selectColor(firstColorBtn);
    }
});

function changeMainImage(img) {
    const mainImage = document.getElementById('main-image');
    mainImage.src = img.querySelector('img')?.src || img.style.backgroundImage;
}
</script>
@endsection
