@if($getRecord()?->order_details)
    <div class="space-y-6">
        @php
            $orderDetails = $getRecord()->order_details;
        @endphp
        
        <!-- Product Card -->
        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-lg p-6">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <b> <label class="text-xs font-extrabold text-blue-700 uppercase tracking-wide">🛍️ Selected Product</label> </b>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $orderDetails['product'] ?? 'N/A' }}</p>
                    @if(!empty($orderDetails['color']))
                        <p class="text-sm text-gray-700 mt-2">
                            🎨 <span class="font-semibold">Color:</span> {{ $orderDetails['color'] }}
                        </p>
                    @endif
                    @if(!empty($orderDetails['size']))
                        <p class="text-sm text-gray-700 mt-1">
                            📏 <span class="font-semibold">Size:</span> {{ $orderDetails['size'] }}
                        </p>
                    @endif
                </div>
                <div class="text-3xl">🛍️</div>
            </div>
        </div>

        <!-- Quantity & Pricing Grid -->
        <div class="grid grid-cols-3 gap-4">
            <!-- Quantity -->
            <div class="bg-gradient-to-br from-purple-50 to-pink-50 border border-purple-200 rounded-lg p-4">
                <b> <label class="text-xs font-extrabold text-purple-700 uppercase tracking-wide">📊 Order Quantity</label> </b>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $orderDetails['quantity'] ?? 'N/A' }} <span class="text-lg text-gray-600">units</span></p>
            </div>

            <!-- Subtotal -->
            <div class="bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-lg p-4">
                <b> <label class="text-xs font-extrabold text-green-700 uppercase tracking-wide">💰 Base Price</label> </b>
                <p class="text-3xl font-bold text-green-700 mt-2">€{{ number_format((float)($orderDetails['subtotal'] ?? 0), 2) }}</p>
            </div>

            <!-- Discount -->
            <div class="bg-gradient-to-br from-orange-50 to-amber-50 border border-orange-200 rounded-lg p-4">
                <b> <label class="text-xs font-extrabold text-orange-700 uppercase tracking-wide">🎉 Volume Discount</label> </b>
                <p class="text-3xl font-bold text-orange-700 mt-2">-€{{ number_format((float)($orderDetails['discount'] ?? 0), 2) }}</p>
            </div>
        </div>

        <!-- Total Card (Large & Prominent) -->
        <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl p-8 shadow-lg">
            <b> <label class="text-sm font-extrabold text-green-100 uppercase tracking-wider">✨ Final Amount Due</label> </b>
            <p class="text-5xl font-bold text-white mt-3">€{{ number_format((float)($orderDetails['total'] ?? 0), 2) }}</p>
           <b> <p class="text-green-100 text-sm mt-2">Total price after discount</p> </b>
        </div>

        <!-- Designs Section -->
        @if(!empty($orderDetails['designs']) && count($orderDetails['designs']) > 0)
            <div class="border-t-2 border-gray-200 pt-6">
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-2xl">🎨</span>
                  <b>  <h3 class="text-lg font-bold text-gray-900">Custom Designs Added</h3> </b>
                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full">{{ count($orderDetails['designs']) }} Design{{ count($orderDetails['designs']) !== 1 ? 's' : '' }}</span>
                </div>
                
                <div class="grid grid-cols-1 gap-3">
                    @foreach($orderDetails['designs'] as $index => $design)
                        <div class="bg-gradient-to-r from-slate-50 to-slate-100 border-l-4 border-blue-500 rounded-lg p-4 flex items-center justify-between hover:shadow-md transition">
                            <div>
                               <b> <p class="font-semibold text-gray-900">Design {{ $index + 1 }}</p> </b>
                                <p class="text-sm text-gray-600 mt-1">
                                    📏 Size: <span class="font-medium">{{ $design['size'] === 'small' ? '≤ 10 cm (Small)' : '> 10 cm (Large)' }}</span>
                                </p>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-6 text-center">
                <p class="text-gray-500 text-sm">🎨 No custom designs added for this order</p>
            </div>
        @endif

        <!-- Summary Footer -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center">
            <p class="text-sm text-gray-700">
                <span class="font-semibold text-lg">📋 Order Summary:</span> <br class="md:hidden">
                <span class="font-semibold">{{ $orderDetails['quantity'] ?? 1 }}</span> units of 
                <span class="font-semibold">{{ $orderDetails['product'] ?? 'N/A' }}</span> 
                @if(!empty($orderDetails['designs']))
                    with <span class="font-semibold">{{ count($orderDetails['designs']) }}</span> custom design{{ count($orderDetails['designs']) !== 1 ? 's' : '' }}
                @endif
            </p>
        </div>
    </div>
@else
    <div class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-8 text-center">
        <p class="text-gray-500 text-lg">📭 No order details available</p>
        <p class="text-gray-400 text-sm mt-2">This is a regular contact request without pricing information</p>
    </div>
@endif

