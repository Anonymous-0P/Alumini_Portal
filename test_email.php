<?php

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Message;

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Current mail configuration:\n";
echo "Driver: " . config('mail.default') . "\n";
echo "Host: " . config('mail.mailers.smtp.host') . "\n";
echo "Port: " . config('mail.mailers.smtp.port') . "\n";
echo "Encryption: " . config('mail.mailers.smtp.encryption') . "\n";
echo "Username: " . config('mail.mailers.smtp.username') . "\n";
echo "From Address: " . config('mail.from.address') . "\n";
echo "From Name: " . config('mail.from.name') . "\n";
echo "Verify SSL: " . (config('mail.mailers.smtp.verify_peer') ? 'Yes' : 'No') . "\n";
echo "Allow Self-Signed: " . (config('mail.mailers.smtp.stream.ssl.allow_self_signed') ? 'Yes' : 'No') . "\n";

echo "\nAttempting to send test email...\n";

try {
    Mail::raw('This is a test email from the Alumni Portal at ' . date('Y-m-d H:i:s'), function (Message $message) {
        $message->to(config('mail.mailers.smtp.username'))
                ->subject('Test Email from Alumni Portal');
    });
    
    echo "Email sent successfully!\n";
} catch (\Exception $e) {
    echo "Error sending email: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
