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
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:1000',
            'request_type' => 'nullable|string',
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

        // Create the client request
        $clientRequest = ClientRequest::create($validated);

        // Queue the emails
        Mail::queue(new ClientRequestReceived($clientRequest));
        Mail::queue(new AdminNotificationNewRequest($clientRequest));

        return redirect()->back()->with('success', 'Thank you for your request!, Our team will get back to you shortly.');
    }
}
