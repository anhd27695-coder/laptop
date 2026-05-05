<?php

// File: check-email-config.php
// Chạy: php check-email-config.php

echo "=== EMAIL CONFIGURATION CHECK ===\n\n";

// Load .env file
$envFile = __DIR__ . '/.env';
if (!file_exists($envFile)) {
    echo "❌ File .env không tồn tại!\n";
    exit(1);
}

$envContent = file_get_contents($envFile);
$lines = explode("\n", $envContent);

$config = [];
foreach ($lines as $line) {
    $line = trim($line);
    if (empty($line) || strpos($line, '#') === 0) {
        continue;
    }
    
    if (strpos($line, '=') !== false) {
        list($key, $value) = explode('=', $line, 2);
        $config[trim($key)] = trim($value);
    }
}

// Check MAIL configuration
$mailKeys = ['MAIL_MAILER', 'MAIL_HOST', 'MAIL_PORT', 'MAIL_USERNAME', 'MAIL_PASSWORD', 'MAIL_FROM_ADDRESS'];

echo "📧 Mail Configuration:\n";
echo str_repeat("-", 50) . "\n";

foreach ($mailKeys as $key) {
    $value = $config[$key] ?? 'NOT SET';
    
    // Mask password
    if ($key === 'MAIL_PASSWORD' && $value !== 'NOT SET') {
        $value = str_repeat('*', strlen($value));
    }
    
    $status = ($value !== 'NOT SET') ? '✅' : '❌';
    echo sprintf("%s %-20s = %s\n", $status, $key, $value);
}

echo "\n";

// Recommendations
echo "💡 Khuyến nghị:\n";
echo str_repeat("-", 50) . "\n";

$mailer = $config['MAIL_MAILER'] ?? 'NOT SET';

if ($mailer === 'NOT SET' || $mailer === 'log') {
    echo "⚠️  MAIL_MAILER = '$mailer'\n";
    echo "   Email sẽ được lưu vào log thay vì gửi thật.\n";
    echo "   Để gửi email thật, đổi thành 'smtp'\n\n";
    
    echo "📝 Cách sửa:\n";
    echo "   1. Mở file .env\n";
    echo "   2. Đổi MAIL_MAILER=log thành MAIL_MAILER=smtp\n";
    echo "   3. Cấu hình SMTP (xem EMAIL_SETUP_GUIDE.md)\n";
    echo "   4. Chạy: php artisan config:clear\n\n";
}

if ($mailer === 'smtp') {
    $host = $config['MAIL_HOST'] ?? 'NOT SET';
    $username = $config['MAIL_USERNAME'] ?? 'NOT SET';
    
    if ($host === 'NOT SET' || $username === 'NOT SET') {
        echo "❌ SMTP chưa được cấu hình đầy đủ!\n";
        echo "   Xem hướng dẫn trong EMAIL_SETUP_GUIDE.md\n\n";
    } else {
        echo "✅ SMTP đã được cấu hình!\n";
        echo "   Host: $host\n";
        echo "   Username: $username\n\n";
        
        echo "🧪 Test email:\n";
        echo "   Truy cập: http://localhost:8000/test-email\n\n";
    }
}

echo "\n📖 Xem hướng dẫn chi tiết: EMAIL_SETUP_GUIDE.md\n";
