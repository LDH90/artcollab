<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ChatController;
use App\Models\Product;
use App\Models\VolumeDiscount;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/services', function () {
    return view('pages.services');
})->name('services');

Route::get('/prices', function () {
    return view('pages.prices', [
        'products' => Product::where('active', true)->get(),
        'volumeDiscounts' => VolumeDiscount::where('active', true)->orderBy('min_quantity')->get()
    ]);
})->name('prices');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/thank-you', function () {
    return view('pages.thank-you');
})->name('thank-you');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/pricing/submit', [ContactController::class, 'submitPricingOrder'])->name('pricing.submit');

// Chat API routes
Route::prefix('api/chat')->group(function () {
    Route::post('/message', [ChatController::class, 'sendMessage']);
    Route::get('/quick-replies', [ChatController::class, 'getQuickReplies']);
    Route::get('/history', [ChatController::class, 'getHistory']);
    Route::post('/escalate', [ChatController::class, 'escalate']);
    Route::post('/quick-reply', [ChatController::class, 'saveQuickReply']);
});

