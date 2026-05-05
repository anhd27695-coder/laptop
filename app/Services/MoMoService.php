<?php

namespace App\Services;

class MoMoService
{
    private $partnerCode;
    private $accessKey;
    private $secretKey;
    private $endpoint;

    public function __construct()
    {
        $this->partnerCode = env('MOMO_PARTNER_CODE', 'MOMOBKUN20180529');
        $this->accessKey = env('MOMO_ACCESS_KEY', 'klm05TvNBzhg7h7j');
        $this->secretKey = env('MOMO_SECRET_KEY', 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa');
        $this->endpoint = env('APP_ENV') === 'production' 
            ? 'https://payment.momo.vn/v2/gateway/api/create'
            : 'https://test-payment.momo.vn/v2/gateway/api/create';
    }

    public function createPayment($orderId, $amount, $orderInfo, $returnUrl, $notifyUrl, $paymentType = 'qr')
    {
        $requestId = time() . "";
        
        // Ensure amount is integer (remove decimal)
        $amount = (int) $amount;
        
        // Determine request type based on payment type
        switch ($paymentType) {
            case 'atm':
                $requestType = "payWithATM";
                break;
            case 'credit':
                $requestType = "payWithCC"; // Credit Card
                break;
            case 'qr':
            default:
                $requestType = "captureWallet"; // QR Code
                break;
        }
        
        $extraData = "";

        // Create raw signature
        $rawHash = "accessKey=" . $this->accessKey . 
                   "&amount=" . $amount . 
                   "&extraData=" . $extraData . 
                   "&ipnUrl=" . $notifyUrl . 
                   "&orderId=" . $orderId . 
                   "&orderInfo=" . $orderInfo . 
                   "&partnerCode=" . $this->partnerCode . 
                   "&redirectUrl=" . $returnUrl . 
                   "&requestId=" . $requestId . 
                   "&requestType=" . $requestType;

        $signature = hash_hmac("sha256", $rawHash, $this->secretKey);

        $data = [
            'partnerCode' => $this->partnerCode,
            'partnerName' => "NextTech",
            'storeId' => "NextTechStore",
            'requestId' => $requestId,
            'amount' => (string) $amount,  // Ensure amount is passed as string
            'orderId' => (string) $orderId,
            'orderInfo' => $orderInfo,
            'redirectUrl' => $returnUrl,
            'ipnUrl' => $notifyUrl,
            'lang' => 'vi',
            'extraData' => $extraData,
            'requestType' => $requestType,
            'signature' => $signature
        ];

        $result = $this->execPostRequest($this->endpoint, json_encode($data));
        return json_decode($result, true);
    }

    public function verifySignature($data)
    {
        // For callback/IPN, accessKey is not included in the data
        // Required fields for callback verification (excluding accessKey)
        $requiredFields = ['amount', 'extraData', 'message', 'orderId', 
                          'orderInfo', 'partnerCode', 'requestId', 'responseTime', 
                          'resultCode', 'transId'];
        
        foreach ($requiredFields as $field) {
            if (!isset($data[$field])) {
                \Log::warning("Missing field in MoMo callback: " . $field, $data);
                return false;
            }
        }
        
        $rawHash = "accessKey=" . $this->accessKey .
                   "&amount=" . $data['amount'] .
                   "&extraData=" . $data['extraData'] .
                   "&message=" . $data['message'] .
                   "&orderId=" . $data['orderId'] .
                   "&orderInfo=" . $data['orderInfo'] .
                   "&partnerCode=" . $data['partnerCode'] .
                   "&requestId=" . $data['requestId'] .
                   "&responseTime=" . $data['responseTime'] .
                   "&resultCode=" . $data['resultCode'] .
                   "&transId=" . $data['transId'];

        $signature = hash_hmac("sha256", $rawHash, $this->secretKey);

        return $signature === $data['signature'];
    }

    private function execPostRequest($url, $data)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($data)
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            \Log::error('MoMo CURL Error', ['error' => $error, 'url' => $url, 'http_code' => $httpCode]);
        }
        
        return $result;
    }
}
