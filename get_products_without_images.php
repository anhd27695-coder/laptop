<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$products = \App\Models\Product::whereNull('main_image')
    ->with(['category', 'brand'])
    ->get(['id', 'name', 'category_id', 'brand_id', 'cpu', 'ram', 'storage']);

echo "Products without images:\n\n";
foreach($products as $product) {
    echo sprintf(
        "ID: %d | %s | Brand: %s | Category: %s\n",
        $product->id,
        $product->name,
        $product->brand->name ?? 'N/A',
        $product->category->name ?? 'N/A'
    );
}

echo "\nTotal: " . $products->count() . " products\n";
