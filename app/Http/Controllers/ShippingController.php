<?php

namespace App\Http\Controllers;

use App\Services\LocationIQService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ShippingController extends Controller
{
    protected $locationIQService;

    public function __construct(LocationIQService $locationIQService)
    {
        $this->locationIQService = $locationIQService;
    }

    public function calculateDistanceFee(Request $request)
    {
        $request->validate([
            'to_address' => 'required|string|max:500',
            'weight' => 'nullable|integer|min:1|max:50000',
        ]);

        $fromAddress = config('services.locationiq.shop_location.address');
        $toAddress = $request->to_address;
        $weight = $request->weight ?? 2000;

        try {
            // Calculate Distance
            $distanceResult = $this->locationIQService->calculateDistance($fromAddress, $toAddress);

            if (!$distanceResult) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể tính toán khoảng cách cho địa chỉ này.'
                ]);
            }

            // Calculate Fee
            $feeResult = $this->locationIQService->calculateShippingFee(
                $distanceResult['distance_km'],
                $weight
            );

            // Estimate Time
            $timeResult = $this->locationIQService->estimateDeliveryTime($distanceResult['distance_km']);

            return response()->json([
                'success' => true,
                'data' => array_merge($distanceResult, $feeResult, $timeResult),
                'meta' => [
                    'from' => $fromAddress,
                    'to' => $toAddress
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Shipping Calculation Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tính phí vận chuyển.'
            ], 500);
        }
    }

    public function autocompleteAddress(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2|max:200',
            'limit' => 'nullable|integer|min:1|max:10'
        ]);

        $suggestions = $this->locationIQService->autocomplete(
            $request->q,
            $request->limit ?? 5
        );

        return response()->json([
            'success' => true,
            'suggestions' => $suggestions
        ]);
    }
}
