<?php

namespace App\Http\Controllers;

use App\Mail\AdminNotificationNewRequest;
use App\Mail\ClientRequestReceived;
use App\Models\ClientRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class ContactController extends Controller
{
    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'nullable|string|max:1000',
            'product' => 'nullable|string',
            'quantity' => 'nullable|integer|min:1',
            'designs' => 'nullable|string',
            'subtotal' => 'nullable|numeric',
            'discount' => 'nullable|numeric',
            'total' => 'nullable|numeric',
            'request_type' => 'nullable|string',
            'g-recaptcha-response' => 'nullable',
        ]);

        // Determine if it's a quote request (from pricing page) or contact form
        $isQuoteRequest = !empty($validated['product']);
        
        if ($isQuoteRequest) {
            // Quote request from pricing page
            $designsArray = [];
            if (!empty($validated['designs'])) {
                $designsArray = json_decode($validated['designs'], true);
            }
            
            $orderDetails = [
                'product' => $validated['product'],
                'quantity' => (int)($validated['quantity'] ?? 1),
                'designs' => $designsArray,
                'subtotal' => (float)($validated['subtotal'] ?? 0),
                'discount' => (float)($validated['discount'] ?? 0),
                'total' => (float)($validated['total'] ?? 0),
            ];

            $clientRequest = ClientRequest::create([
                'name' => $validated['name'] ?? 'Quote Request',
                'email' => $validated['email'] ?? '',
                'phone' => $validated['phone'] ?? '',
                'message' => 'Quote Request from Pricing Calculator',
                'request_type' => 'custom-design',
                'status' => 'pending',
                'order_details' => $orderDetails,
            ]);
        } else {
            // Regular contact form - all fields required
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'message' => 'required|string|max:1000',
                'request_type' => 'required|string|in:custom-design,consultation,bulk-order,other',
                'g-recaptcha-response' => 'required',
            ]);

            // Verify reCAPTCHA (only in production)
            if (env('APP_ENV') === 'production') {
                $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => env('RECAPTCHA_SECRET_KEY'),
                    'response' => $request->input('g-recaptcha-response'),
                ]);

                $recaptchaData = $recaptchaResponse->json();

                if (!$recaptchaData['success'] || ($recaptchaData['score'] ?? 1) < 0.5) {
                    return redirect()->back()->withErrors(['g-recaptcha-response' => 'reCAPTCHA verification failed. Please try again.'])->withInput();
                }
            }

            $clientRequest = ClientRequest::create($validated);
        }

        // Queue the emails
        Mail::queue(new ClientRequestReceived($clientRequest));
        Mail::queue(new AdminNotificationNewRequest($clientRequest));

        return redirect()->back()->with('success', 'Thank you for your request! Our team will get back to you shortly.');
    }

    public function submitPricingOrder(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'product' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'designs' => 'required|string',
            'subtotal' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'total' => 'required|numeric',
            'g-recaptcha-response' => 'required',
        ]);

        // Verify reCAPTCHA (only in production)
        if (env('APP_ENV') === 'production') {
            $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => env('RECAPTCHA_SECRET_KEY'),
                'response' => $request->input('g-recaptcha-response'),
            ]);

            $recaptchaData = $recaptchaResponse->json();

            if (!$recaptchaData['success'] || ($recaptchaData['score'] ?? 1) < 0.5) {
                return redirect()->back()->withErrors(['g-recaptcha-response' => 'reCAPTCHA verification failed. Please try again.'])->withInput();
            }
        }

        // Create order details
        $orderDetails = [
            'product' => $validated['product'],
            'quantity' => $validated['quantity'],
            'designs' => json_decode($validated['designs'], true),
            'subtotal' => $validated['subtotal'],
            'discount' => $validated['discount'] ?? 0,
            'total' => $validated['total'],
        ];

        // Create the  order request
        $clientRequest = ClientRequest::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'message' => 'Custom Order Request from Pricing Calculator',
            'request_type' => 'custom-design',
            'status' => 'pending',
            'order_details' => $orderDetails,
        ]);

        // Queue the emails
        Mail::queue(new ClientRequestReceived($clientRequest));
        Mail::queue(new AdminNotificationNewRequest($clientRequest));

        return redirect()->route('thank-you')->with('success', 'Order submitted successfully! We will contact you shortly.');
    }
}
