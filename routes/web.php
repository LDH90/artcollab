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

Route::get('/products', function () {
    $products = Product::where('active', true)->get();
    // Debug: log each product's image path
    foreach ($products as $p) {
        if ($p->image) {
            \Log::info("Product {$p->id}: {$p->name} => Image: {$p->image}");
        }
    }
    return view('pages.products', [
        'products' => $products,
    ]);
})->name('products');

Route::get('/debug/products', function () {
    $products = Product::all();
    ?>
    <html>
    <head><title>Products Debug</title></head>
    <body style="font-family: monospace; padding: 20px;">
    <h1>Products Debug Information</h1>
    <?php foreach ($products as $p): ?>
        <div style="border: 1px solid #ccc; padding: 10px; margin: 10px 0;">
            <p><strong>ID:</strong> <?= $p->id ?></p>
            <p><strong>Name:</strong> <?= $p->name ?></p>
            <p><strong>Image (raw):</strong> <code><?= $p->image ?? 'NULL' ?></code></p>
            <?php if ($p->image): ?>
                <?php
                    $imagePath = $p->image;
                    if (!str_starts_with($imagePath, 'products/')) {
                        $imagePath = 'products/' . $imagePath;
                    }
                    $imageSrc = asset('storage/' . $imagePath);
                    $physicalPath = storage_path('app/public/' . $imagePath);
                    $fileExists = file_exists($physicalPath);
                ?>
                <p><strong>Computed path:</strong> <code><?= $imagePath ?></code></p>
                <p><strong>Generated URL:</strong> <code><?= $imageSrc ?></code></p>
                <p><strong>Physical location:</strong> <code><?= $physicalPath ?></code></p>
                <p><strong>File exists:</strong> <strong style="color: <?= $fileExists ? 'green' : 'red' ?>"><?= $fileExists ? 'YES' : 'NO' ?></strong></p>
                <p><strong>Preview:</strong></p>
                <img src="<?= $imageSrc ?>" style="max-width: 200px; max-height: 200px; border: 1px solid #ccc;" alt="<?= $p->name ?>">
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    </body>
    </html>
    <?php
});

Route::get('/products/{product}', function (Product $product) {
    return view('pages.product-detail', [
        'product' => $product,
        'volumeDiscounts' => VolumeDiscount::where('active', true)->orderBy('min_quantity')->get()
    ]);
})->name('products.show');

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
    return view('pages.thank-you', [
        'contactEmail' => \App\Models\Settings::getData('email') ?? 'hello@seawearstudio.com'
    ]);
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

