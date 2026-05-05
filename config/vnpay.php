<?php

return [
    'tmn_code' => env('VNPAY_TMN_CODE', 'JTP7NRT8'),
    'hash_secret' => env('VNPAY_HASH_SECRET', 'HPKAWSNSCL8SKJWNED1H3K277MSTOH8W'),
    'url' => env('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'),
    'return_url' => env('VNPAY_RETURN_URL', 'http://localhost:8000/vnpay/return'),
    'api_url' => env('VNPAY_API_URL', 'https://sandbox.vnpayment.vn/merchant_webapi/api/transaction'),
];
