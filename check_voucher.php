<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Voucher;
use Carbon\Carbon;

$voucher = Voucher::where('code', 'TEST1')->first();

if ($voucher) {
    echo "Code: " . $voucher->code . "\n";
    echo "Name: " . $voucher->name . "\n";
    echo "Active: " . ($voucher->is_active ? 'Yes' : 'No') . "\n";
    echo "Start Date: " . $voucher->start_date . "\n";
    echo "End Date: " . $voucher->end_date . "\n";
    echo "Current Time: " . Carbon::now() . "\n";
    echo "Usage: " . $voucher->used_count . "/" . $voucher->usage_limit . "\n";
    echo "\n--- Validation Check ---\n";
    echo "Is Active: " . ($voucher->is_active ? 'PASS' : 'FAIL') . "\n";
    
    $now = Carbon::now();
    echo "Start Date Check: " . ($now->gte($voucher->start_date) ? 'PASS' : 'FAIL (too early)') . "\n";
    echo "End Date Check: " . ($now->lte($voucher->end_date) ? 'PASS' : 'FAIL (expired)') . "\n";
    echo "Usage Limit Check: " . (($voucher->usage_limit && $voucher->used_count >= $voucher->usage_limit) ? 'FAIL (limit reached)' : 'PASS') . "\n";
    echo "\nFinal Result: " . ($voucher->isValid() ? 'VALID ✓' : 'INVALID ✗') . "\n";
} else {
    echo "Voucher TEST1 not found\n";
}
