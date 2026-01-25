@extends('layouts.app')

@section('title', 'Pricing | Seawear Studio')

@section('content')
<!-- reCAPTCHA Script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<!-- Hero Section -->
<section class="bg-gray-900 text-white py-20 px-6">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="text-5xl font-bold mb-6 font-playfair">Interactive Pricing Calculator</h1>
        <p class="text-xl">Build your custom order and see the price in real-time</p>
    </div>
</section>

<!-- Main Content Section -->
<section class="py-20 px-6 bg-white">
    <div class="max-w-7xl mx-auto">
        
        <!-- Stepper Progress -->
        <div class="mb-12 max-w-2xl mx-auto">
            <div class="flex justify-between items-center mb-8">
                <!-- Step 1 -->
                <div class="flex flex-col items-center flex-1">
                    <div class="w-12 h-12 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-lg step-indicator" id="step1Indicator">1</div>
                    <p class="text-sm font-semibold text-gray-700 mt-2">Configure</p>
                </div>
                <div class="flex-1 h-1 bg-gray-300 step-line" id="line1-2"></div>
                
                <!-- Step 2 -->
                <div class="flex flex-col items-center flex-1">
                    <div class="w-12 h-12 rounded-full bg-gray-300 text-gray-600 font-bold flex items-center justify-center text-lg step-indicator" id="step2Indicator">2</div>
                    <p class="text-sm font-semibold text-gray-600 mt-2">Your Info</p>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            
            <!-- Left Column: Configuration -->
            <div>
                <div class="bg-white rounded-lg shadow-lg p-8" id="pricingCalculator">
                    
                    <!-- STEP 1: Configure Order -->
                    <div id="step1Content">
                        <!-- Product Selection -->
                        <div class="mb-8">
                            <label class="block text-lg font-bold text-gray-800 mb-4">Select Your Product</label>
                            <select id="productSelect" name="productSelect" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600">
                                <option value="">Choose a product...</option>
                                @forelse($products as $product)
                                    <option value="{{ $product->slug }}">{{ $product->name }} - €{{ number_format($product->price, 2) }}</option>
                                @empty
                                    <option disabled>No products available</option>
                                @endforelse
                            </select>
                        </div>

                        <!-- Quantity -->
                        <div class="mb-8">
                            <label class="block text-lg font-bold text-gray-800 mb-4">Quantity</label>
                            <input type="number" id="quantity" min="1" value="1" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600">
                            <p class="text-sm text-gray-600 mt-2">How many items do you want to order?</p>
                        </div>

                        <!-- Add Designs -->
                        <div class="mb-8">
                            <label class="block text-lg font-bold text-gray-800 mb-4">Add Design(s) <span class="text-blue-600" id="designCounter">(0 added)</span></label>
                            <p class="text-sm text-gray-600 mb-4">💡 You can add <strong>multiple designs</strong> - each will be priced separately based on size:</p>
                            
                            <div class="bg-blue-50 p-4 rounded-lg mb-4 border border-blue-200">
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="font-semibold text-blue-900">≤ 10 cm Design</p>
                                        <p class="text-2xl font-bold text-blue-600">€5 per design</p>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-blue-900">> 10 cm Design</p>
                                        <p class="text-2xl font-bold text-blue-600">€8 per design</p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-3 mb-4">
                                <div class="flex gap-3">
                                    <select id="designSize" name="designSize" required class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600">
                                        <option value="">Select design size...</option>
                                        <option value="small">≤ 10 cm (€5)</option>
                                        <option value="large">> 10 cm (€8)</option>
                                    </select>
                                    <button id="addDesignBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                                        + Add Design
                                    </button>
                                </div>
                            </div>

                            <!-- Designs List -->
                            <div id="designsList" class="space-y-2">
                            </div>
                        </div>

                        <!-- Next Button -->
                        <button onclick="goToStep2()" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition">
                            Continue to Next Step →
                        </button>
                    </div>

                    <!-- STEP 2: User Information -->
                    <div id="step2Content" style="display: none;">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Your Information</h2>
                        
                        <form id="orderForm" action="{{ route('pricing.submit') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name *</label>
                                <input type="text" id="orderName" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>
                                <input type="email" id="orderEmail" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Phone *</label>
                                <input type="tel" id="orderPhone" name="phone" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600">
                            </div>

                            <!-- Hidden fields for order details -->
                            <input type="hidden" id="orderProduct" name="product">
                            <input type="hidden" id="orderQuantity" name="quantity">
                            <input type="hidden" id="orderDesigns" name="designs">
                            <input type="hidden" id="orderSubtotal" name="subtotal">
                            <input type="hidden" id="orderDiscount" name="discount">
                            <input type="hidden" id="orderTotal" name="total">

                            <!-- reCAPTCHA -->
                            <div class="flex justify-center mb-6">
                                <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="flex gap-3 mt-8">
                                <button type="button" onclick="goToStep1()" class="flex-1 px-6 py-3 border border-gray-300 rounded-lg font-semibold hover:bg-gray-50 transition">
                                    ← Back
                                </button>
                                <button type="submit" class="flex-1 px-6 py-3 bg-white text-blue-600 rounded-lg font-semibold hover:bg-blue-700 transition">
                                    ✓ Submit Order
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: Price Summary -->
            <div>
                <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-lg shadow-xl p-8 text-white sticky top-20">
                    <h2 class="text-2xl font-bold mb-6">Price Summary</h2>

                    <!-- Breakdown -->
                    <div class="space-y-3 mb-6 pb-6 border-b border-blue-400">
                        <div class="flex justify-between text-sm">
                            <span>Product Price:</span>
                            <span id="productPrice">€0</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span>Quantity:</span>
                            <span id="quantityDisplay">1 x</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span>Design Costs:</span>
                            <span id="designPrice">€0</span>
                        </div>
                        
                        <!-- Designs Summary -->
                        <div id="summaryDesignsList" class="mt-3 pt-3 border-t border-blue-300"></div>
                        
                        <div class="flex justify-between text-sm font-semibold text-blue-200">
                            <span>Subtotal:</span>
                            <span id="subtotal">€0</span>
                        </div>
                    </div>

                    <!-- Volume Discount -->
                    <div id="discountSection" class="mb-6 pb-6 border-b border-blue-400" style="display:none;">
                        <div class="bg-blue-500 bg-opacity-50 p-3 rounded-lg mb-3">
                            <p class="text-sm font-semibold mb-2">✓ Volume Discount Applied!</p>
                            <div class="flex justify-between text-sm">
                                <span>Discount:</span>
                                <span id="discountPercent">0%</span>
                            </div>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span>Discount Amount:</span>
                            <span id="discountAmount">€0</span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="text-center">
                        <p class="text-sm text-blue-200 mb-2">Total Price</p>
                        <p class="text-4xl font-bold" id="totalPrice">€0</p>
                    </div>

                    <form action="{{ route('pricing.submit') }}" method="POST" class="mt-8">
                        @csrf
                        <!-- Hidden fields with order summary -->
                        <input type="hidden" id="quoteProduct" name="product" value="">
                        <input type="hidden" id="quoteQuantity" name="quantity" value="">
                        <input type="hidden" id="quoteDesigns" name="designs" value="">
                        <input type="hidden" id="quoteSubtotal" name="subtotal" value="">
                        <input type="hidden" id="quoteDiscount" name="discount" value="">
                        <input type="hidden" id="quoteTotal" name="total" value="">
                        
                        <button type="submit" class="w-full bg-white text-blue-600 font-bold py-3 rounded-lg hover:bg-gray-100 transition">
                            Request Quote
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Volume Discount Info -->
<section class="bg-gray-50 py-16 px-6">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-3xl font-bold text-gray-800 mb-8">💰 Volume Discount</h2>
        <div class="grid md:grid-cols-4 gap-6">
            @forelse($volumeDiscounts as $discount)
                <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-500">
                    <p class="font-bold text-gray-800 mb-2">{{ $discount->label }}</p>
                    <p class="text-3xl font-bold text-green-600">{{ $discount->discount_percent }}% OFF</p>
                </div>
            @empty
                <p class="text-gray-600">No volume discounts available</p>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gray-900 text-white py-16 px-6">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl font-bold mb-6">Ready to Order?</h2>
        <p class="text-lg mb-8">Use our calculator above to build your order, then contact us for a detailed quote and delivery timeline</p>
        <a href="{{ route('contact') }}" class="bg-white text-gray-900 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            Contact Us Now
        </a>
    </div>
</section>

<script>
    const products = @json($products->mapWithKeys(fn($p) => [$p->slug => ['name' => $p->name, 'price' => (float)$p->price]])->all());

    const volumeDiscounts = @json($volumeDiscounts->toArray());

    const designPrices = {
        'small': 5,
        'large': 8
    };

    let designs = [];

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

    const productSelect = document.getElementById('productSelect');
    const quantity = document.getElementById('quantity');
    const designSize = document.getElementById('designSize');
    const addDesignBtn = document.getElementById('addDesignBtn');
    const designsList = document.getElementById('designsList');

    function updatePrice() {
        const selectedProduct = productSelect.value;
        const qty = parseInt(quantity.value) || 1;

        if (!selectedProduct) {
            document.getElementById('productPrice').textContent = '€0';
            document.getElementById('quantityDisplay').textContent = '0 x';
            document.getElementById('designPrice').textContent = '€0';
            document.getElementById('subtotal').textContent = '€0';
            document.getElementById('totalPrice').textContent = '€0';
            document.getElementById('discountSection').style.display = 'none';
            return;
        }

        const productPrice = products[selectedProduct].price;
        const designCost = designs.reduce((sum, d) => sum + d.price, 0);
        const subtotal = (productPrice * qty) + (designCost * qty);

        // Calculate discount using dynamic discounts
        let discount = 0;
        let discountPercent = getDiscountPercent(qty);

        discount = (subtotal * discountPercent) / 100;
        const total = subtotal - discount;

        // Update UI
        document.getElementById('productPrice').textContent = '€' + productPrice.toFixed(2);
        document.getElementById('quantityDisplay').textContent = qty + ' x';
        document.getElementById('designPrice').textContent = '€' + (designCost).toFixed(2);
        document.getElementById('subtotal').textContent = '€' + subtotal.toFixed(2);
        document.getElementById('totalPrice').textContent = '€' + total.toFixed(2);

        if (discountPercent > 0) {
            document.getElementById('discountSection').style.display = 'block';
            document.getElementById('discountPercent').textContent = discountPercent + '%';
            document.getElementById('discountAmount').textContent = '€' + discount.toFixed(2);
        } else {
            document.getElementById('discountSection').style.display = 'none';
        }
    }

    function renderDesigns() {
        designsList.innerHTML = '';
        const summaryList = document.getElementById('summaryDesignsList');
        summaryList.innerHTML = '';
        
        designs.forEach((design, index) => {
            const div = document.createElement('div');
            div.className = 'flex justify-between items-center bg-gray-100 p-3 rounded-lg';
            div.innerHTML = `
                <span class="text-sm font-semibold text-gray-800">
                    Design ${index + 1}: ${design.size === 'small' ? '≤ 10 cm' : '> 10 cm'} - €${design.price}
                </span>
                <button onclick="removeDesign(${index})" class="text-red-600 hover:text-red-800 font-bold">×</button>
            `;
            designsList.appendChild(div);
            
            // Add to summary
            const summaryDiv = document.createElement('div');
            summaryDiv.className = 'text-xs text-blue-100 flex justify-between';
            summaryDiv.innerHTML = `
                <span>Design ${index + 1}: ${design.size === 'small' ? '≤ 10 cm' : '> 10 cm'}</span>
                <span>€${design.price}</span>
            `;
            summaryList.appendChild(summaryDiv);
        });
        
        // Update counter
        const counter = designs.length;
        document.getElementById('designCounter').textContent = counter > 0 ? `(${counter} added)` : '(0 added)';
    }

    function removeDesign(index) {
        designs.splice(index, 1);
        renderDesigns();
        updatePrice();
    }

    addDesignBtn.addEventListener('click', () => {
        const size = designSize.value;
        designs.push({
            size: size,
            price: designPrices[size]
        });
        designSize.value = '';
        renderDesigns();
        updatePrice();
    });

    productSelect.addEventListener('change', updatePrice);
    quantity.addEventListener('change', updatePrice);
    quantity.addEventListener('input', updatePrice);

    // Stepper Navigation
    function goToStep1() {
        document.getElementById('step1Content').style.display = 'block';
        document.getElementById('step2Content').style.display = 'none';
        
        document.getElementById('step1Indicator').classList.remove('bg-gray-300', 'text-gray-600');
        document.getElementById('step1Indicator').classList.add('bg-blue-600', 'text-white');
        document.getElementById('step2Indicator').classList.remove('bg-blue-600', 'text-white');
        document.getElementById('step2Indicator').classList.add('bg-gray-300', 'text-gray-600');
        document.getElementById('line1-2').classList.remove('bg-green-600');
        document.getElementById('line1-2').classList.add('bg-gray-300');
    }

    function goToStep2() {
        document.getElementById('step1Content').style.display = 'none';
        document.getElementById('step2Content').style.display = 'block';
        
        document.getElementById('step1Indicator').classList.remove('bg-blue-600', 'text-white');
        document.getElementById('step1Indicator').classList.add('bg-green-600', 'text-white');
        document.getElementById('step2Indicator').classList.remove('bg-gray-300', 'text-gray-600');
        document.getElementById('step2Indicator').classList.add('bg-blue-600', 'text-white');
        document.getElementById('line1-2').classList.remove('bg-gray-300');
        document.getElementById('line1-2').classList.add('bg-green-600');
        
        // Scroll to the form with delay
        setTimeout(() => {
            document.getElementById('step2Content').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 100);
    }

    // Fill hidden fields before form submission
    document.getElementById('orderForm').addEventListener('submit', function(e) {
        const qty = parseInt(document.getElementById('quantity').value) || 1;
        const selectedProduct = document.getElementById('productSelect').value;
        const productPrice = products[selectedProduct].price;
        const designCost = designs.reduce((sum, d) => sum + d.price, 0);
        const subtotal = (productPrice * qty) + (designCost * qty);

        const discountPercent = getDiscountPercent(qty);
        const discount = (subtotal * discountPercent) / 100;
        const total = subtotal - discount;

        // Fill hidden fields with calculated values
        document.getElementById('orderProduct').value = products[selectedProduct].name;
        document.getElementById('orderQuantity').value = qty;
        document.getElementById('orderDesigns').value = JSON.stringify(designs);
        document.getElementById('orderSubtotal').value = subtotal.toFixed(2);
        document.getElementById('orderDiscount').value = discount.toFixed(2);
        document.getElementById('orderTotal').value = total.toFixed(2);

        console.log('Order submitted with values:', {
            product: products[selectedProduct].name,
            quantity: qty,
            subtotal: subtotal.toFixed(2),
            discount: discount.toFixed(2),
            total: total.toFixed(2)
        });
    });

    // Fill quote form hidden fields before submission
    const quoteForm = document.querySelector('form[action="{{ route('contact.store') }}"]');
    if (quoteForm) {
        quoteForm.addEventListener('submit', function(e) {
            const selectedProduct = document.getElementById('productSelect').value;
            
            if (!selectedProduct) {
                // No product selected, just submit empty form
                return true;
            }
            
            const qty = parseInt(document.getElementById('quantity').value) || 1;
            const productPrice = products[selectedProduct]?.price || 0;
            const designCost = designs.reduce((sum, d) => sum + d.price, 0);
            const subtotal = (productPrice * qty) + (designCost * qty);

            const discountPercent = getDiscountPercent(qty);
            const discount = (subtotal * discountPercent) / 100;
            const total = subtotal - discount;

            // Fill hidden fields
            document.getElementById('quoteProduct').value = products[selectedProduct]?.name || '';
            document.getElementById('quoteQuantity').value = qty;
            document.getElementById('quoteDesigns').value = JSON.stringify(designs);
            document.getElementById('quoteSubtotal').value = subtotal.toFixed(2);
            document.getElementById('quoteDiscount').value = discount.toFixed(2);
            document.getElementById('quoteTotal').value = total.toFixed(2);
            
            console.log('Quote submitted with values:', {
                product: products[selectedProduct]?.name,
                quantity: qty,
                subtotal: subtotal.toFixed(2),
                discount: discount.toFixed(2),
                total: total.toFixed(2)
            });
        });
    }

</script>
@endsection
