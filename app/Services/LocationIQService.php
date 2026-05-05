<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LocationIQService
{
    protected $apiKey;
    protected $apiUrl;
    protected $timeout;

    public function __construct()
    {
        $this->apiKey = config('services.locationiq.api_key');
        $this->apiUrl = config('services.locationiq.api_url');
        $this->timeout = config('services.locationiq.timeout', 30);
    }

    /**
     * Geocode an address to coordinates
     */
    public function geocode(string $address): ?array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->get($this->apiUrl . '/search.php', [
                    'key' => $this->apiKey,
                    'q' => $address,
                    'format' => 'json',
                    'limit' => 1,
                    'countrycodes' => 'vn',
                ]);

            if ($response->successful() && !empty($response->json())) {
                $data = $response->json()[0];
                return [
                    'lat' => (float) $data['lat'],
                    'lon' => (float) $data['lon'],
                    'display_name' => $data['display_name']
                ];
            }

            Log::warning('LocationIQ Geocode failed for address: ' . $address, ['status' => $response->status(), 'body' => $response->body()]);
            return null;
        } catch (\Exception $e) {
            Log::error('LocationIQ Geocode Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Calculate route and distance between two addresses
     */
    public function calculateDistance(string $fromAddress, string $toAddress): ?array
    {
        $fromCoords = $this->geocode($fromAddress);
        
        // If fromAddress is the shop (configured in .env), use configured coords if available to save 1 API call
        if ($fromAddress === config('services.locationiq.shop_location.address')) {
             $fromCoords = [
                 'lat' => config('services.locationiq.shop_location.lat'),
                 'lon' => config('services.locationiq.shop_location.lon'),
             ];
        }

        $toCoords = $this->geocode($toAddress);

        if (!$fromCoords || !$toCoords) {
            return null;
        }

        return $this->getRoute($fromCoords, $toCoords);
    }

    /**
     * Get routing details between coordinates
     */
    private function getRoute(array $fromCoords, array $toCoords): ?array
    {
        try {
            $coordinates = "{$fromCoords['lon']},{$fromCoords['lat']};{$toCoords['lon']},{$toCoords['lat']}";
            
            $response = Http::timeout($this->timeout)
                ->get("https://us1.locationiq.com/v1/directions/driving/{$coordinates}", [
                    'key' => $this->apiKey,
                    'steps' => 'false',
                    'geometries' => 'geojson',
                    'overview' => 'simplified'
                ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['routes'][0])) {
                    $route = $data['routes'][0];
                    return [
                        'distance_km' => round($route['distance'] / 1000, 2),
                        'duration_minutes' => round($route['duration'] / 60),
                        'from_coords' => $fromCoords,
                        'to_coords' => $toCoords,
                        'route_summary' => null // LocationIQ simple routing might not give summary text 
                    ];
                }
            }
            
            Log::warning('LocationIQ Route failed', ['status' => $response->status()]);
            return null;

        } catch (\Exception $e) {
            Log::error('LocationIQ Route Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Calculate shipping fee based on distance and weight
     */
    public function calculateShippingFee(float $distanceKm, int $weight = 2000): array
    {
        // 1. Base Fee: 20,000 VND for first 20km
        $baseDistance = 20;
        $baseFee = 20000;
        
        // 2. Extra Distance Fee: 1,500 VND/km
        $extraDistance = max(0, $distanceKm - $baseDistance);
        $distanceFee = $extraDistance * 1500;

        // 3. Weight Fee: 1,000 VND/500g for weight > 2000g
        $baseWeight = 2000;
        $extraWeight = max(0, $weight - $baseWeight);
        // Round up extra weight to nearest 500g
        $weightUnits = ceil($extraWeight / 500); 
        $weightFee = $weightUnits * 1000;

        // Calculate subtotal
        $subtotal = $baseFee + $distanceFee + $weightFee;

        // 4. Fuel Surcharge: 5%
        $fuelSurcharge = $subtotal * 0.05;

        // Total
        $totalFee = $subtotal + $fuelSurcharge;

        // 5. Cap at 100,000 VND
        $maxFee = 100000;
        $isCapped = false;
        if ($totalFee > $maxFee) {
            $totalFee = $maxFee;
            $isCapped = true;
        }

        // Round to nearest 1000
        $totalFee = round($totalFee / 1000) * 1000;

        return [
            'distance_km' => $distanceKm,
            'weight_g' => $weight,
            'base_fee' => $baseFee,
            'distance_fee' => $distanceFee,
            'weight_fee' => $weightFee,
            'fuel_surcharge' => $fuelSurcharge,
            'total_fee' => (int) $totalFee,
            'max_shipping_fee' => $maxFee,
            'is_capped' => $isCapped,
            'calculation_method' => 'LocationIQ Distance-based'
        ];
    }

    /**
     * Estimate delivery time
     */
    public function estimateDeliveryTime(float $distanceKm): array
    {
        $now = now();
        
        if ($distanceKm <= 10) {
            $minHours = 2;
            $maxHours = 4;
            $text = "Giao trong ngày (2-4 giờ)";
        } elseif ($distanceKm <= 50) {
            $minHours = 4;
            $maxHours = 8;
            $text = "Giao trong ngày (4-8 giờ)";
        } elseif ($distanceKm <= 200) {
            $minHours = 24;
            $maxHours = 48;
            $text = "1-2 ngày";
        } else {
            $minHours = 48;
            $maxHours = 72;
            $text = "2-3 ngày";
        }

        return [
            'min_hours' => $minHours,
            'max_hours' => $maxHours,
            'min_delivery_date' => $now->copy()->addHours($minHours)->format('d/m/Y H:i'),
            'max_delivery_date' => $now->copy()->addHours($maxHours)->format('d/m/Y H:i'),
            'delivery_time_text' => $text
        ];
    }

    /**
     * Autocomplete address
     */
    public function autocomplete(string $query, int $limit = 5): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->get($this->apiUrl . '/autocomplete.php', [
                    'key' => $this->apiKey,
                    'q' => $query,
                    'format' => 'json',
                    'limit' => $limit,
                    'countrycodes' => 'vn',
                    'normalizecity' => 1,
                    'addressdetails' => 1,
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            return [];
        } catch (\Exception $e) {
            Log::error('LocationIQ Autocomplete Exception: ' . $e->getMessage());
            return [];
        }
    }
    
    public function testConnection(): bool
    {
        try {
            $response = Http::get($this->apiUrl . '/balance.php', [
                 'key' => $this->apiKey
            ]);
            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }
}
