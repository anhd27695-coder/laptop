<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voucher;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class LuckyWheelController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        // Check if user already spun today
        $lastSpin = session('last_spin_date');
        $dailySpinUsed = $lastSpin === date('Y-m-d');
        
        // Check bonus spins from orders
        $bonusSpins = session('lucky_spins', 0);
        
        $canSpin = !$dailySpinUsed || $bonusSpins > 0;
        
        return view('lucky-wheel.index', compact('canSpin', 'dailySpinUsed', 'bonusSpins'));
    }
    
    public function spin(Request $request)
    {
        // Check if user can spin
        $lastSpin = session('last_spin_date');
        $dailySpinUsed = $lastSpin === date('Y-m-d');
        $bonusSpins = session('lucky_spins', 0);
        
        if ($dailySpinUsed && $bonusSpins <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn đã hết lượt quay! Quay lại vào ngày mai hoặc mua hàng ≥50tr để nhận thêm lượt quay 😊'
            ]);
        }
        
        // Define prizes with probabilities (Total = 100%)
        // Rebalanced for better user experience - more winning chances!
        $prizes = [
            ['name' => 'Voucher 500K', 'value' => 500000, 'type' => 'fixed', 'probability' => 2, 'color' => '#FF6B6B'], // 2% - Rare but possible!
            ['name' => 'Voucher 200K', 'value' => 200000, 'type' => 'fixed', 'probability' => 5, 'color' => '#4ECDC4'], // 5% - Uncommon
            ['name' => 'Voucher 100K', 'value' => 100000, 'type' => 'fixed', 'probability' => 10, 'color' => '#45B7D1'], // 10% - Common
            ['name' => 'Voucher 50K', 'value' => 50000, 'type' => 'fixed', 'probability' => 25, 'color' => '#FFA07A'], // 25% - Very common
            ['name' => 'Giảm 20%', 'value' => 20, 'type' => 'percent', 'probability' => 8, 'color' => '#98D8C8'], // 8% - Nice discount
            ['name' => 'Giảm 10%', 'value' => 10, 'type' => 'percent', 'probability' => 15, 'color' => '#F7DC6F'], // 15% - Good discount
            ['name' => 'Miễn phí ship', 'value' => 0, 'type' => 'freeship', 'probability' => 15, 'color' => '#BB8FCE'], // 15% - Useful
            ['name' => 'Chúc may mắn lần sau', 'value' => 0, 'type' => 'nothing', 'probability' => 20, 'color' => '#95A5A6'], // 20% - Reduced from 60%!
        ];
        
        // Random prize based on probability - FIXED LOGIC
        $totalProbability = array_sum(array_column($prizes, 'probability'));
        $random = rand(1, $totalProbability * 100) / 100; // Random from 0.01 to 100.00
        
        $currentProbability = 0;
        $selectedPrize = null;
        
        foreach ($prizes as $index => $prize) {
            $currentProbability += $prize['probability'];
            if ($random <= $currentProbability) {
                $selectedPrize = $prize;
                $selectedPrize['index'] = $index;
                break;
            }
        }
        
        // Debug logging
        \Log::info('Lucky Wheel Spin', [
            'user_id' => auth()->id(),
            'random' => $random,
            'selected_prize' => $selectedPrize['name'],
            'prize_type' => $selectedPrize['type'],
            'prize_value' => $selectedPrize['value']
        ]);
        
        
        // Create voucher if won (anything except "nothing")
        $voucherCode = null;
        $prizeType = $selectedPrize['type'] ?? 'fixed';
        
        if ($prizeType !== 'nothing') {
            try {
                $voucherCode = 'LUCKY-' . strtoupper(Str::random(8));
                
                $discountType = $prizeType;
                $discountValue = $selectedPrize['value'];
                
                // Determine minimum order value based on prize type
                if ($discountType === 'fixed') {
                    $minOrderValue = $discountValue * 2; // Fixed vouchers require 2x the value
                } elseif ($discountType === 'percent') {
                    $minOrderValue = 100000; // Percentage discounts require min 100k order
                } else { // freeship
                    $minOrderValue = 0; // Freeship has no minimum
                }
                
                // Map prize types to voucher types (database uses 'percentage' not 'percent')
                $voucherType = $discountType === 'percent' ? 'percentage' : 'fixed';
                if ($discountType === 'freeship') {
                    $voucherType = 'fixed'; // Freeship is treated as fixed with 0 value
                }
                
                $voucherData = [
                    'code' => $voucherCode,
                    'user_id' => auth()->id(), // Assign voucher to current user
                    'name' => $selectedPrize['name'], // Use prize name as voucher name
                    'description' => 'Phần thưởng từ Vòng quay may mắn - Hết hạn sau 15 ngày',
                    'type' => $voucherType,
                    'value' => $discountValue,
                    'min_order_value' => $minOrderValue,
                    'max_discount' => $discountType === 'percent' ? 500000 : null, // Max 500K for percentage discounts
                    'usage_limit' => 1,
                    'used_count' => 0,
                    'start_date' => now(),
                    'end_date' => now()->addDays(15), // Expires in 15 days
                    'is_active' => true,
                ];
                
                \Log::info('Creating Lucky Wheel Voucher', $voucherData);
                
                Voucher::create($voucherData);
                
                \Log::info('Voucher created successfully', ['code' => $voucherCode]);
            } catch (\Exception $e) {
                \Log::error('Failed to create lucky wheel voucher', [
                    'error' => $e->getMessage(),
                    'prize' => $selectedPrize['name'],
                    'user_id' => auth()->id()
                ]);
                // Set voucherCode to null so user gets appropriate message
                $voucherCode = null;
            }
        }
        
        // Track spin usage: Use bonus spin first, then daily spin
        if ($bonusSpins > 0) {
            // Consume bonus spin
            session(['lucky_spins' => $bonusSpins - 1]);
        } else {
            // Use daily spin
            session(['last_spin_date' => date('Y-m-d')]);
        }
        
        return response()->json([
            'success' => true,
            'prize' => $selectedPrize,
            'voucherCode' => $voucherCode,
            'message' => $voucherCode ? "Chúc mừng! Bạn nhận được {$selectedPrize['name']}" : $selectedPrize['name']
        ]);
    }
    
    public function exchangePoints(Request $request)
    {
        $user = Auth::user();
        $pointsRequired = 20;
        
        if ($user->points < $pointsRequired) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không đủ điểm! Cần ' . $pointsRequired . ' điểm để đổi 1 lượt quay.'
            ]);
        }
        
        // Deduct points
        $user->decrement('points', $pointsRequired);
        
        // Add bonus spin
        $currentSpins = session('lucky_spins', 0);
        session(['lucky_spins' => $currentSpins + 1]);
        
        // Create notification
        \App\Models\Notification::create([
            'user_id' => $user->id,
            'type' => 'points_exchange',
            'title' => '🎰 Đổi điểm thành công!',
            'message' => 'Bạn đã đổi ' . $pointsRequired . ' điểm lấy 1 lượt quay Vòng quay may mắn!',
            'link' => route('lucky-wheel'),
            'icon' => '🎁',
            'is_read' => false,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Đổi thành công! Bạn nhận được 1 lượt quay.',
            'newPoints' => $user->points,
            'newSpins' => $currentSpins + 1
        ]);
    }
}
