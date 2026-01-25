@extends('layouts.app')

@section('title', $product->name . ' - Seawear Studio')

@section('content')
<!-- reCAPTCHA Script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<div class="min-h-screen bg-white pt-20">
    <!-- Breadcrumb -->
    <div class="max-w-7xl mx-auto px-12 py-12">
        <div class="flex items-center gap-2 text-gray-600 text-sm">
            <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Home</a>
            <span>/</span>
            <a href="{{ route('products') }}" class="hover:text-blue-600 transition">Products</a>
            <span>/</span>
            <span class="text-gray-900 font-semibold">{{ $product->name }}</span>
        </div>
    </div>

    <!-- Product Detail Section -->
    <div class="w-full px-6 py-12 bg-white">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
            
            <!-- Product Image Gallery - Takes 2 columns -->
            <div class="md:col-span-1">
                <!-- Main Image -->
                <div class="mb-6">
                    @if($product->image)
                        @php
                            $imageSrc = str_starts_with($product->image, 'http') 
                                ? $product->image 
                                : asset('storage/' . $product->image);
                        @endphp
                        <img id="main-image" src="{{ $imageSrc }}" alt="{{ $product->name }}" class="w-full h-64 sm:h-80 md:h-96 lg:h-[600px] object-cover rounded-lg bg-gray-100">
                    @else
                        <div class="w-full h-64 sm:h-80 md:h-96 lg:h-[600px] flex items-center justify-center bg-gray-300 rounded-lg">
                            <span class="text-gray-600 text-lg">No Image Available</span>
                        </div>
                    @endif
                </div>

                <!-- Thumbnails Box -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">Product Images</h3>
                    <div class="flex gap-2 overflow-x-auto pb-2" style="scrollbar-width: thin;">
                        @if($product->image)
                            <div class="w-16 h-16 border-2 border-gray-300 rounded cursor-pointer overflow-hidden hover:border-blue-600 transition flex-shrink-0" onclick="changeMainImage(this)">
                                @php
                                    $imageSrc = str_starts_with($product->image, 'http') 
                                        ? $product->image 
                                        : asset('storage/' . $product->image);
                                @endphp
                                <img src="{{ $imageSrc }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            </div>
                        @endif
                        
                        <!-- Product Images from database -->
                        @forelse($product->images as $productImage)
                            <div class="w-16 h-16 border-2 border-gray-200 rounded cursor-pointer overflow-hidden hover:border-blue-600 transition flex-shrink-0" onclick="changeMainImage(this)">
                                @php
                                    $imageSrc = str_starts_with($productImage->image, 'http') 
                                        ? $productImage->image 
                                        : asset('storage/' . $productImage->image);
                                @endphp
                                <img src="{{ $imageSrc }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            </div>
                        @empty
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Product Configuration & Summary - Right Side -->
            <div class="md:col-span-1 space-y-6">
                
                <!-- Step 1: Configuration -->
                <div id="step1Content">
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
                    @php
                        $colorsArray = is_array($product->colors) ? $product->colors : array_filter(array_map('trim', explode(',', $product->colors ?? '')));
                    @endphp
                    @if(!empty($colorsArray))
                        <div class="pb-6 border-b">
                            <h3 class="text-sm font-bold text-gray-900 mb-3">Color</h3>
                            <div class="flex gap-4 flex-wrap items-center">
                                @foreach($colorsArray as $index => $color)
                                    <button class="color-btn group relative w-12 h-12 rounded-full border-3 border-gray-300 hover:border-blue-600 transition-all duration-300 flex-shrink-0" 
                                            style="background-color: {{ $color }}; box-shadow: 0 0 0 0 rgba(0,0,0,0.1);"
                                            data-color="{{ $color }}"
                                            title="{{ $color }}"
                                            onclick="selectColor(this)">
                                        <span class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 text-xs text-gray-600 whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity font-mono">{{ $color }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Size Selection -->
                    @php
                        $sizesArray = is_array($product->sizes) ? $product->sizes : array_filter(array_map('trim', explode(',', $product->sizes ?? '')));
                    @endphp
                    @if(!empty($sizesArray))
                        <div class="pb-6 border-b">
                            <h3 class="text-sm font-bold text-gray-900 mb-3">Size</h3>
                            <div class="flex gap-2 flex-wrap">
                                @foreach($sizesArray as $size)
                                    <button class="size-btn w-12 h-12 border-2 border-gray-300 rounded font-semibold text-gray-700 hover:border-blue-600 transition-all duration-300 text-sm flex items-center justify-center" 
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
                        <h3 class="text-sm font-bold text-gray-900 mb-2">Quantity</h3>
                        <div class="flex items-center gap-2">
                            <button class="border border-gray-300 rounded-full w-8 h-8 flex items-center justify-center hover:bg-gray-100 transition font-semibold text-sm" onclick="decreaseQuantity()">
                                −
                            </button>
                            <input type="number" id="quantity" value="1" min="1" class="w-12 text-center border border-gray-300 rounded px-2 py-1 font-semibold text-sm" readonly>
                            <button class="border border-gray-300 rounded-full w-8 h-8 flex items-center justify-center hover:bg-gray-100 transition font-semibold text-sm" onclick="increaseQuantity()">
                                +
                            </button>
                        </div>
                    </div>

                    <!-- Design Selection -->
                    <div class="pb-6 border-b">
                        <h3 class="text-sm font-bold text-gray-900 mb-3">Design <span class="text-blue-600 text-xs" id="designCounter">(0 added)</span></h3>
                        <p class="text-xs text-gray-600 mb-3">Add custom designs to your product:</p>
                        
                        <div class="bg-blue-50 p-3 rounded-lg mb-3 border border-blue-200">
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <p class="font-semibold text-blue-900 text-xs">≤ 10 cm</p>
                                    <p class="text-lg font-bold text-blue-600">€5</p>
                                </div>
                                <div>
                                    <p class="font-semibold text-blue-900 text-xs">> 10 cm</p>
                                    <p class="text-lg font-bold text-blue-600">€8</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-2 mb-3">
                            <select id="designSize" class="flex-1 px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                                <option value="">Select one or multiple designs...</option>
                                <option value="small">≤ 10 cm (€5)</option>
                                <option value="large">> 10 cm (€8)</option>
                            </select>
                            <button onclick="addDesign()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-semibold transition">
                                Add
                            </button>
                        </div>

                        <!-- Designs List -->
                        <div id="designsList" class="space-y-2">
                        </div>
                    </div>

                    <!-- Stock Status -->
                    <div class="flex items-center gap-2 text-green-600 font-semibold text-sm pb-6 border-b">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        In stock
                    </div>

                    <!-- Order Now Button -->
                    <button onclick="goToStep2()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition-all duration-300 text-lg">
                        ORDER NOW
                    </button>
                </div>

                <!-- Step 2: Contact Form -->
                <div id="step2Content" style="display:none;">
                    <form id="orderForm" action="{{ route('pricing.submit') }}" method="POST" class="space-y-3">
                        @csrf
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Complete Your Order</h2>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name *</label>
                            <input type="text" id="orderName" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Email *</label>
                            <input type="email" id="orderEmail" name="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Phone *</label>
                            <input type="tel" id="orderPhone" name="phone" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Message</label>
                            <textarea id="orderMessage" name="message" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"></textarea>
                        </div>

                        <!-- Hidden fields for order details -->
                        <input type="hidden" id="orderProduct" name="product" value="{{ $product->name }}">
                        <input type="hidden" id="orderQuantity" name="quantity" value="1">
                        <input type="hidden" id="orderSubtotal" name="subtotal" value="{{ $product->price }}">
                        <input type="hidden" id="orderDiscount" name="discount" value="0">
                        <input type="hidden" id="orderTotal" name="total" value="{{ $product->price }}">
                        <input type="hidden" id="orderColor" name="color" value="">
                        <input type="hidden" id="orderSize" name="size" value="">
                        <input type="hidden" id="orderDesigns" name="designs" value="">

                        <!-- reCAPTCHA -->
                        <div class="flex justify-center mb-3">
                            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="flex gap-2 mt-4">
                            <button type="button" onclick="goToStep1()" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-50 transition text-sm">
                                ← Back
                            </button>
                            <button type="submit" class="flex-1 px-3 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition text-sm">
                                ✓ Submit Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Price Summary Section - Right Column -->
            <div class="md:col-span-1">
                <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-lg shadow-xl p-6 text-white sticky top-20">
                    <h2 class="text-xl font-bold mb-4">Order Summary</h2>

                    <!-- Product Info -->
                    <div class="space-y-2 mb-4 pb-4 border-b border-blue-400 text-sm">
                        <div class="flex justify-between">
                            <span class="font-semibold">Product:</span>
                            <span>{{ $product->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-semibold">Color:</span>
                            <span id="summaryColor">Not selected</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-semibold">Size:</span>
                            <span id="summarySize">Not selected</span>
                        </div>
                    </div>

                    <!-- Breakdown -->
                    <div class="space-y-2 mb-4 pb-4 border-b border-blue-400 text-sm">
                        <div class="flex justify-between">
                            <span>Unit Price:</span>
                            <span id="unitPrice">${{ number_format($product->price, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Quantity:</span>
                            <span id="summaryQuantity">1 ×</span>
                        </div>
                        
                        <!-- Designs List in Summary -->
                        <div id="summaryDesignsList" class="mt-2 pt-2 border-t border-blue-300 space-y-1"></div>
                        
                        <div class="flex justify-between font-semibold text-blue-100 text-base">
                            <span>Subtotal:</span>
                            <span id="summarySubtotal">${{ number_format($product->price, 2) }}</span>
                        </div>
                    </div>

                    <!-- Volume Discount Section -->
                    <div id="discountSection" class="mb-4 pb-4 border-b border-blue-400" style="display:none;">
                        <div class="bg-blue-500 bg-opacity-50 p-3 rounded-lg mb-2">
                            <p class="text-sm font-semibold mb-2">✓ Volume Discount Applied!</p>
                            <div class="flex justify-between text-sm">
                                <span>Discount:</span>
                                <span id="discountPercent">0%</span>
                            </div>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span>Discount Amount:</span>
                            <span id="discountAmount">$0</span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="text-center">
                        <p class="text-xs text-blue-200 mb-2">Total Price</p>
                        <p class="text-4xl font-bold" id="summaryTotal">${{ number_format($product->price, 2) }}</p>
                    </div>

                    <p class="text-xs text-blue-200 text-center mt-4">Price updates as you change selection</p>
                </div>
            </div>
        </div>

        <!-- Description Section - Below the product grid - Full Width -->
        @if($product->description || $product->full_description)
            <div class="mt-16 col-span-full">
                @if($product->description)
                    <div class="mb-12 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-8 border border-blue-200 shadow-md">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-1 h-8 bg-gradient-to-b from-blue-600 to-indigo-600 rounded"></div>
                            <h2 class="text-3xl font-bold text-gray-900 font-playfair">Overview</h2>
                        </div>
                        <div class="text-gray-700 text-lg leading-relaxed max-w-4xl">
                            {{ $product->description }}
                        </div>
                    </div>
                @endif

                @if($product->full_description)
                    <div class="mt-12 bg-white rounded-xl p-8 border border-gray-200 shadow-md">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-1 h-8 bg-gradient-to-b from-green-600 to-cyan-600 rounded"></div>
                            <h2 class="text-3xl font-bold text-gray-900 font-playfair">Product Details</h2>
                        </div>
                        <div class="prose prose-lg max-w-4xl text-gray-700 leading-relaxed space-y-4">
                            <div class="text-base leading-8 whitespace-pre-line">
                                {!! nl2br(e($product->full_description)) !!}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- Volume Discount Info -->
        @if($volumeDiscounts->count() > 0)
            <div class="bg-gray-50 py-12 px-6 rounded-lg mt-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-8">💰 Volume Discounts</h2>
                <div class="grid md:grid-cols-4 gap-6">
                    @foreach($volumeDiscounts as $discount)
                        <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-500 hover:shadow-lg transition-shadow">
                            <p class="font-bold text-gray-800 mb-2">{{ $discount->label }}</p>
                            <p class="text-3xl font-bold text-green-600 mb-2">{{ $discount->discount_percent }}% OFF</p>
                            <p class="text-sm text-gray-600">
                                @if($discount->max_quantity)
                                    {{ $discount->min_quantity }} - {{ $discount->max_quantity }} items
                                @else
                                    {{ $discount->min_quantity }}+ items
                                @endif
                            </p>
                        </div>
                    @endforeach
                </div>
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
            <div class="mt-12 pt-8 border-t border-dotted border-gray-300">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">More Products</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($relatedProducts as $related)
                        <a href="{{ route('products.show', $related->slug) }}" class="group cursor-pointer">
                            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-2xl hover:scale-105 hover:-translate-y-2 transition-all duration-300">
                                <div class="relative w-full h-40 bg-gray-200 overflow-hidden">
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
                                <div class="p-3">
                                    <h3 class="text-sm font-bold text-gray-900 mb-1 group-hover:text-blue-600 transition-colors duration-300">{{ $related->name }}</h3>
                                    <p class="text-lg font-bold text-gray-900">${{ number_format($related->price, 2) }}</p>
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
const productPrice = {{ $product->price }};
const volumeDiscounts = @json($volumeDiscounts->toArray());

// Function to get discount percentage based on quantity
function getDiscountPercent(qty) {
    let discountPercent = 0;
    
    for (const discount of volumeDiscounts) {
        if (qty >= discount.min_quantity) {
            if (discount.max_quantity === null || qty <= discount.max_quantity) {
                discountPercent = discount.discount_percent;
            } else if (discount.max_quantity === null) {
                discountPercent = discount.discount_percent;
            }
        }
    }
    
    return discountPercent;
}

function updatePriceSummary() {
    const quantity = parseInt(document.getElementById('quantity').value) || 1;
    const subtotal = productPrice * quantity;
    
    // Calculate design costs
    const designsCost = designs.reduce((sum, design) => sum + design.price, 0) * quantity;
    const subtotalWithDesigns = subtotal + designsCost;
    
    // Calculate discount
    const discountPercent = getDiscountPercent(quantity);
    const discountAmount = (subtotalWithDesigns * discountPercent) / 100;
    const total = subtotalWithDesigns - discountAmount;
    
    // Update UI
    document.getElementById('summaryQuantity').textContent = quantity + ' ×';
    document.getElementById('summarySubtotal').textContent = '$' + subtotalWithDesigns.toFixed(2);
    document.getElementById('summaryTotal').textContent = '$' + total.toFixed(2);
    
    // Update hidden fields
    document.getElementById('orderQuantity').value = quantity;
    document.getElementById('orderSubtotal').value = subtotal.toFixed(2);
    document.getElementById('orderDiscount').value = discountAmount.toFixed(2);
    document.getElementById('orderTotal').value = total.toFixed(2);
    
    // Show/hide discount section
    if (discountPercent > 0) {
        document.getElementById('discountSection').style.display = 'block';
        document.getElementById('discountPercent').textContent = discountPercent + '%';
        document.getElementById('discountAmount').textContent = '$' + discountAmount.toFixed(2);
    } else {
        document.getElementById('discountSection').style.display = 'none';
    }
}

function increaseQuantity() {
    document.getElementById('quantity').value = parseInt(document.getElementById('quantity').value) + 1;
    updatePriceSummary();
}

function decreaseQuantity() {
    const current = parseInt(document.getElementById('quantity').value);
    if (current > 1) {
        document.getElementById('quantity').value = current - 1;
        updatePriceSummary();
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
    const colorValue = btn.dataset.color;
    document.getElementById('summaryColor').textContent = colorValue || 'Not selected';
    
    // Store the selected color value
    selectedColorValue = colorValue || '';
    
    // Update hidden form field
    document.getElementById('orderColor').value = selectedColorValue;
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
    
    // Update displayed size name
    const sizeValue = btn.dataset.size;
    document.getElementById('summarySize').textContent = sizeValue || 'Not selected';
    
    // Store the selected size value
    selectedSizeValue = sizeValue || '';
    
    // Update hidden form field
    document.getElementById('orderSize').value = selectedSizeValue;
}

// Design Management
let designs = [];

function addDesign() {
    const designSize = document.getElementById('designSize').value;
    if (!designSize) {
        alert('Please select a design size');
        return;
    }

    const price = designSize === 'small' ? 5 : 8;
    designs.push({ size: designSize, price: price });
    
    document.getElementById('designSize').value = '';
    renderDesigns();
    updatePriceSummary();
}

function removeDesign(index) {
    designs.splice(index, 1);
    renderDesigns();
    updatePriceSummary();
}

function renderDesigns() {
    const designsList = document.getElementById('designsList');
    const summaryList = document.getElementById('summaryDesignsList');
    const counter = document.getElementById('designCounter');
    
    counter.textContent = `(${designs.length} added)`;
    
    designsList.innerHTML = designs.map((design, index) => `
        <div class="flex justify-between items-center bg-gray-50 p-2 rounded text-sm">
            <span class="font-semibold">${design.size === 'small' ? '≤ 10 cm' : '> 10 cm'}</span>
            <div class="flex items-center gap-2">
                <span class="text-blue-600 font-bold">€${design.price}</span>
                <button onclick="removeDesign(${index})" class="text-red-600 hover:text-red-800 font-bold text-xs">✕</button>
            </div>
        </div>
    `).join('');
    
    // Update summary designs list
    summaryList.innerHTML = designs.map((design, index) => `
        <div class="flex justify-between text-xs text-blue-100">
            <span>Design ${index + 1}: ${design.size === 'small' ? '≤ 10 cm' : '> 10 cm'}</span>
            <span>€${design.price}</span>
        </div>
    `).join('');
}

// Stepper Navigation
function goToStep1() {
    document.getElementById('step1Content').style.display = 'block';
    document.getElementById('step2Content').style.display = 'none';
}

function goToStep2() {
    document.getElementById('step1Content').style.display = 'none';
    document.getElementById('step2Content').style.display = 'block';
    
    // Scroll to form
    setTimeout(() => {
        document.getElementById('step2Content').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 100);
}

// Store selected color and size
let selectedColorValue = '';
let selectedSizeValue = '';

// Fill hidden fields before form submission
document.addEventListener('submit', function(e) {
    if (e.target.id === 'orderForm') {
        const quantity = parseInt(document.getElementById('quantity').value) || 1;
        
        // Calculate subtotal with designs
        const designsCost = designs.reduce((sum, design) => sum + design.price, 0) * quantity;
        const subtotal = productPrice * quantity + designsCost;
        
        const discountPercent = getDiscountPercent(quantity);
        const discount = (subtotal * discountPercent) / 100;
        const total = subtotal - discount;
        
        // Serialize designs data
        const designsData = designs.map(d => `${d.size}:€${d.price}`).join('; ');

        document.getElementById('orderQuantity').value = quantity;
        document.getElementById('orderSubtotal').value = subtotal.toFixed(2);
        document.getElementById('orderDiscount').value = discount.toFixed(2);
        document.getElementById('orderTotal').value = total.toFixed(2);
        document.getElementById('orderColor').value = selectedColorValue;
        document.getElementById('orderSize').value = selectedSizeValue;
        document.getElementById('orderDesigns').value = designsData || 'None';
    }
});

// Initialize first color as selected
document.addEventListener('DOMContentLoaded', function() {
    const firstColorBtn = document.querySelector('.color-btn');
    if (firstColorBtn) {
        selectColor(firstColorBtn);
    }
    
    const firstSizeBtn = document.querySelector('.size-btn');
    if (firstSizeBtn) {
        selectSize(firstSizeBtn);
    }
    
    // Add event listener for quantity changes
    const quantityInput = document.getElementById('quantity');
    if (quantityInput) {
        quantityInput.addEventListener('change', updatePriceSummary);
        quantityInput.addEventListener('input', updatePriceSummary);
    }
});

function changeMainImage(img) {
    const mainImage = document.getElementById('main-image');
    mainImage.src = img.querySelector('img')?.src || img.style.backgroundImage;
}
</script>
@endsection
