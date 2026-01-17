<?php
/**
 * Simple standalone email test
 * Usage: php simple-email-test.php your-email@example.com
 */

if ($argc < 2) {
    echo "Usage: php simple-email-test.php your-email@example.com\n";
    exit(1);
}

$toEmail = $argv[1];

if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email address!\n";
    exit(1);
}

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Mail;

echo "========================================\n";
echo "Testing Email Configuration\n";
echo "========================================\n\n";

echo "Configuration:\n";
echo "- Driver: " . config('mail.default') . "\n";
echo "- Host: " . config('mail.mailers.smtp.host') . "\n";
echo "- Port: " . config('mail.mailers.smtp.port') . "\n";
echo "- From: " . config('mail.from.address') . "\n\n";

echo "Sending test email to: $toEmail\n";
echo "Please wait...\n\n";

try {
    Mail::raw('This is a test email from Alumni Portal. If you received this, your email is working!', function($message) use ($toEmail) {
        $message->to($toEmail)
                ->subject('Test Email - ' . date('Y-m-d H:i:s'));
    });
    
    echo "✓ SUCCESS! Email sent.\n";
    echo "✓ Check your inbox: $toEmail\n";
    echo "✓ Also check spam folder\n\n";
    
} catch (\Exception $e) {
    echo "✗ FAILED to send email!\n";
    echo "Error: " . $e->getMessage() . "\n\n";
    echo "Troubleshooting:\n";
    echo "1. Check .env has MAIL_PASSWORD set\n";
    echo "2. For Gmail, use App Password\n";
    echo "3. Run: php artisan config:clear\n";
    echo "4. Check: storage/logs/laravel.log\n\n";
    exit(1);
}

echo "========================================\n";
