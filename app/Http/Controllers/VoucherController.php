<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoucherController extends Controller
{
    /**
     * Display user's vouchers
     */
    public function myVouchers()
    {
        $user = Auth::user();
        
        // Get vouchers that belong to this user (from lucky wheel)
        $myVouchers = Voucher::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Separate into active and expired
        $activeVouchers = $myVouchers->filter(function($voucher) {
            return $voucher->isValid();
        });
        
        $expiredVouchers = $myVouchers->filter(function($voucher) {
            return !$voucher->isValid();
        });
        
        return view('vouchers.my-vouchers', compact('activeVouchers', 'expiredVouchers'));
    }
}
