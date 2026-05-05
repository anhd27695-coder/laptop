<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

Route::get('/debug-email', function() {
    $config = config('mail');
    
    echo "<h1>Email Configuration Debug</h1>";
    echo "<pre>";
    echo "MAIL_MAILER: " . $config['default'] . "\n";
    echo "MAIL_HOST: " . $config['mailers']['smtp']['host'] . "\n";
    echo "MAIL_PORT: " . $config['mailers']['smtp']['port'] . "\n";
    echo "MAIL_USERNAME: " . $config['mailers']['smtp']['username'] . "\n";
    echo "MAIL_PASSWORD: " . (empty($config['mailers']['smtp']['password']) ? 'NOT SET' : '***SET***') . "\n";
    echo "MAIL_ENCRYPTION: " . $config['mailers']['smtp']['encryption'] . "\n";
    echo "MAIL_FROM_ADDRESS: " . $config['from']['address'] . "\n";
    echo "MAIL_FROM_NAME: " . $config['from']['name'] . "\n";
    echo "</pre>";
    
    echo "<hr>";
    echo "<h2>Sending Test Email...</h2>";
    
    try {
        Mail::raw('Test email from NextTech - ' . now(), function ($message) {
            $message->to('buituyenkc001@gmail.com')
                ->subject('Debug Test Email - ' . now());
        });
        
        echo "<p style='color: green;'>✅ Email sent successfully!</p>";
        echo "<p>Check Gmail inbox and Spam folder.</p>";
        
    } catch (\Exception $e) {
        echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
});
