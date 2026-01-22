<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of all products.
     */
    public function index()
    {
        $products = Product::where('active', true)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('pages.products', compact('products'));
    }

    /**
     * Display a specific product.
     */
    public function show(Product $product)
    {
        // The route model binding uses the slug as the route key
        return view('pages.product-detail', compact('product'));
    }

    /**
     * Handle the request quote action.
     */
    public function requestQuote(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'size' => 'nullable|string',
            'color' => 'nullable|string',
            'notes' => 'nullable|string|max:500',
        ]);

        // TODO: Create a ClientRequest or send email notification
        // For now, just return success
        return redirect()->back()->with('success', 'Quote request sent successfully!');
    }

    /**
     * Handle the customize action.
     */
    public function customize(Product $product)
    {
        // TODO: Redirect to customization page or show customization modal
        return redirect()->route('products.show', $product->slug)
            ->with('info', 'Customization feature coming soon!');
    }
}
