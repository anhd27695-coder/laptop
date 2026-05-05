<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmail extends Command
{
    protected $signature = 'test:email {email}';
    protected $description = 'Send a test email to verify SMTP configuration';

    public function handle()
    {
        $toEmail = $this->argument('email');
        
        $this->info('Sending test email to: ' . $toEmail);
        
        try {
            Mail::raw('This is a test email from NextTech Newsletter System. If you receive this, your email configuration is working correctly! 🎉', function ($message) use ($toEmail) {
                $message->to($toEmail)
                    ->subject('Test Email from NextTech');
            });
            
            $this->info('✅ Email sent successfully!');
            $this->info('📧 Check your inbox: ' . $toEmail);
            $this->info('💡 If you don\'t see it, check Spam folder');
            
            return 0;
        } catch (\Exception $e) {
            $this->error('❌ Failed to send email!');
            $this->error('Error: ' . $e->getMessage());
            
            $this->newLine();
            $this->warn('💡 Troubleshooting:');
            $this->warn('1. Check .env file for MAIL_* configuration');
            $this->warn('2. If using Gmail, make sure you have App Password (not regular password)');
            $this->warn('3. Run: php artisan config:clear');
            $this->warn('4. Check EMAIL_SETUP_GUIDE.md for detailed instructions');
            
            return 1;
        }
    }
}
