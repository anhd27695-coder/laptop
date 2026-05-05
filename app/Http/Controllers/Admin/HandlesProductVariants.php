<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait HandlesProductVariants
{
    /**
     * Save product variants from request
     */
    protected function saveVariants(Product $product, Request $request)
    {
        if (!$request->has('variants')) {
            return;
        }

        $variants = $request->input('variants', []);
        
        \Illuminate\Support\Facades\Log::info('Saving variants for product ' . $product->id, ['count' => count($variants), 'data' => $variants]);
        
        // Handle deletions
        if ($request->has('delete_variants')) {
            foreach ($request->input('delete_variants') as $variantId) {
                $variant = ProductVariant::find($variantId);
                if ($variant && $variant->product_id == $product->id) {
                    // Delete images
                    if ($variant->main_image) {
                        Storage::disk('public')->delete($variant->main_image);
                    }
                    foreach ($variant->images as $image) {
                        Storage::disk('public')->delete($image->image_path);
                    }
                    $variant->delete();
                }
            }
        }

        // Process each variant
        foreach ($variants as $index => $variantData) {
            // Skip if no color name
            if (empty($variantData['color_name'])) {
                continue;
            }

            $data = [
                'color_name' => $variantData['color_name'],
                'color_code' => $variantData['color_code'] ?? '#000000',
                'price' => !empty($variantData['price']) ? $variantData['price'] : null,
                'sale_price' => !empty($variantData['sale_price']) ? $variantData['sale_price'] : null,
                'stock' => $variantData['stock'] ?? 0,
                'sku' => $variantData['sku'] ?? ($product->sku . '-' . strtoupper(\Illuminate\Support\Str::slug($variantData['color_name'])) . '-' . rand(100, 999)),
                'is_active' => true,
            ];

            // Handle image upload
            if ($request->hasFile("variants.{$index}.image")) {
                $data['main_image'] = $request->file("variants.{$index}.image")->store('products', 'public');
            } elseif (isset($request->allFiles()['variants'][$index]['image'])) {
                 // Fallback explicit check
                 $data['main_image'] = $request->allFiles()['variants'][$index]['image']->store('products', 'public');
            }

            // Update existing or create new
            if (!empty($variantData['id'])) {
                $variant = ProductVariant::find($variantData['id']);
                if ($variant && $variant->product_id == $product->id) {
                    // Delete old image if new one uploaded
                    if (isset($data['main_image']) && $variant->main_image) {
                        Storage::disk('public')->delete($variant->main_image);
                    }
                    $variant->update($data);
                }
            } else {
                $product->variants()->create($data);
            }
        }
    }
}
