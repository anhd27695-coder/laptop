<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    public function specs(Request $request)
    {
        $idsRaw = (string) $request->query('ids', '');
        $parts = preg_split('/[,\s]+/', $idsRaw, -1, PREG_SPLIT_NO_EMPTY);

        $ids = [];
        foreach ($parts as $part) {
            $ids[] = (int) $part;
        }

        $ids = array_values(array_unique(array_filter($ids)));

        // Enforce max 2
        if (count($ids) > 2) {
            $ids = array_slice($ids, 0, 2);
        }

        if (count($ids) === 0) {
            return response()->json(['products' => []]);
        }

        $products = Product::with('brand')
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        $result = [];

        foreach ($ids as $id) {
            $p = $products->get($id);
            if (!$p) {
                continue;
            }

            $result[] = [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'brand' => $p->brand?->name,
                'main_image' => $p->main_image ? '/storage/' . $p->main_image : null,
                'final_price' => $p->final_price,
                'specs' => [
                    'cpu' => $p->cpu,
                    'ram' => $p->ram,
                    'storage' => $p->storage,
                    'screen_size' => $p->screen_size,
                    'graphics_card' => $p->graphics_card,
                    'operating_system' => $p->operating_system,
                    'color' => $p->color,
                    'warranty' => $p->warranty,
                    'price' => $p->final_price,
                ],
            ];
        }

        return response()->json(['products' => $result]);
    }

    public function suggestions(Request $request)
    {
        $idsRaw = (string) $request->query('ids', '');
        $parts = preg_split('/[,\s]+/', $idsRaw, -1, PREG_SPLIT_NO_EMPTY);

        $ids = [];
        foreach ($parts as $part) {
            $ids[] = (int) $part;
        }
        $ids = array_values(array_unique(array_filter($ids)));

        if (count($ids) === 0) {
            return response()->json(['products' => []]);
        }

        $selected = Product::query()->find($ids[0]);
        if (!$selected) {
            return response()->json(['products' => []]);
        }

        $limit = max(1, min(12, (int) $request->query('limit', 8)));
        $excludeIds = $ids;

        // Strategy 1: same category (highest priority)
        $sameCategory = Product::with('brand')
            ->where('is_active', true)
            ->where('id', '!=', $selected->id)
            ->whereNotIn('id', $excludeIds)
            ->where('category_id', $selected->category_id)
            ->inRandomOrder()
            ->limit($limit)
            ->get();

        if ($sameCategory->count() >= $limit) {
            return response()->json([
                'source' => 'same_category',
                'products' => $this->mapSuggestionProducts($sameCategory),
            ]);
        }

        // Strategy 2: same price range (fallback and fill)
        $basePrice = (float) ($selected->final_price ?? $selected->price ?? 0);
        $minPrice = max(0, $basePrice * 0.8);
        $maxPrice = $basePrice * 1.2;

        $fillNeeded = $limit - $sameCategory->count();
        $fallback = Product::with('brand')
            ->where('is_active', true)
            ->where('id', '!=', $selected->id)
            ->whereNotIn('id', array_merge($excludeIds, $sameCategory->pluck('id')->all()))
            ->whereBetween('price', [$minPrice, $maxPrice])
            ->inRandomOrder()
            ->limit($fillNeeded)
            ->get();

        $merged = $sameCategory->concat($fallback)->take($limit)->values();

        return response()->json([
            'source' => $sameCategory->isNotEmpty() ? 'hybrid' : 'price_range',
            'products' => $this->mapSuggestionProducts($merged),
        ]);
    }

    private function mapSuggestionProducts($products): array
    {
        return $products->map(function (Product $p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'brand' => $p->brand?->name,
                'main_image' => $p->main_image ? '/storage/' . $p->main_image : null,
                'final_price' => $p->final_price,
            ];
        })->values()->all();
    }
}

