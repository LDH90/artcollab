<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle($request = \Illuminate\Http\Request::capture());

use App\Models\Product;

$products = Product::all();
foreach ($products as $p) {
    echo "ID: {$p->id}, Name: {$p->name}, Image: {$p->image}\n";
    if ($p->image) {
        $path = str_starts_with($p->image, 'products/') ? $p->image : 'products/' . $p->image;
        $fullPath = storage_path('app/public/' . $path);
        $exists = file_exists($fullPath);
        echo "  Path: $path, Full: $fullPath, Exists: " . ($exists ? 'YES' : 'NO') . "\n";
    }
}
