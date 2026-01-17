<?php

// This script directly updates the .env file with Gmail SMTP settings

$envPath = __DIR__ . '/.env';
if (!file_exists($envPath)) {
    echo "Error: .env file not found!\n";
    exit(1);
}

echo "Reading current .env file...\n";
$envContent = file_get_contents($envPath);

// Make the changes
$changes = [
    'MAIL_MAILER=log' => 'MAIL_MAILER=smtp',
    'MAIL_HOST=smtp.mailgun.org' => 'MAIL_HOST=smtp.gmail.com',
    'MAIL_PORT=587' => 'MAIL_PORT=587',
    'MAIL_ENCRYPTION=tls' => 'MAIL_ENCRYPTION=tls',
    'MAIL_VERIFY_SSL=true' => 'MAIL_VERIFY_SSL=false',
    'MAIL_ALLOW_SELF_SIGNED=false' => 'MAIL_ALLOW_SELF_SIGNED=true',
];

$changesMade = 0;
foreach ($changes as $search => $replace) {
    if (strpos($envContent, $search) !== false) {
        $envContent = str_replace($search, $replace, $envContent);
        echo "Updated: $search -> $replace\n";
        $changesMade++;
    }
}

// Save the updated .env file
if ($changesMade > 0) {
    file_put_contents($envPath, $envContent);
    echo "Successfully updated .env file with $changesMade changes.\n";
} else {
    echo "No changes were needed in the .env file.\n";
}

echo "\nCurrent mail configuration:\n";
echo "MAIL_MAILER: " . (preg_match('/MAIL_MAILER=([^\n]+)/', $envContent, $matches) ? $matches[1] : 'not found') . "\n";
echo "MAIL_HOST: " . (preg_match('/MAIL_HOST=([^\n]+)/', $envContent, $matches) ? $matches[1] : 'not found') . "\n";
echo "MAIL_PORT: " . (preg_match('/MAIL_PORT=([^\n]+)/', $envContent, $matches) ? $matches[1] : 'not found') . "\n";
echo "MAIL_ENCRYPTION: " . (preg_match('/MAIL_ENCRYPTION=([^\n]+)/', $envContent, $matches) ? $matches[1] : 'not found') . "\n";
echo "MAIL_USERNAME: " . (preg_match('/MAIL_USERNAME=([^\n]+)/', $envContent, $matches) ? $matches[1] : 'not found') . "\n";
echo "MAIL_FROM_ADDRESS: " . (preg_match('/MAIL_FROM_ADDRESS=([^\n]+)/', $envContent, $matches) ? $matches[1] : 'not found') . "\n";

echo "\nDon't forget to clear the config cache with: php artisan config:clear\n";
