<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class FixMailConfig extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:fix-config';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix mail configuration issues';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Checking mail configuration...");
        
        // Display current mail configuration
        $this->info("Current Mail Configuration:");
        $this->table(
            ['Setting', 'Value'],
            [
                ['Driver', config('mail.default')],
                ['Host', config('mail.mailers.smtp.host')],
                ['Port', config('mail.mailers.smtp.port')],
                ['Encryption', config('mail.mailers.smtp.encryption')],
                ['Username', config('mail.mailers.smtp.username')],
                ['From Address', config('mail.from.address')],
                ['From Name', config('mail.from.name')],
                ['Verify SSL', config('mail.mailers.smtp.verify_peer') ? 'Yes' : 'No'],
            ]
        );
        
        // Check if .env file exists
        $envPath = base_path('.env');
        if (!File::exists($envPath)) {
            $this->error('.env file not found!');
            return 1;
        }
        
        // Ask user which driver to use
        $driver = $this->choice(
            'Which mail driver would you like to use?',
            ['log', 'smtp', 'sendmail', 'mailgun'],
            0
        );
        
        $envContent = File::get($envPath);
        
        // Update mail driver
        if (preg_match('/^MAIL_MAILER=/m', $envContent)) {
            $envContent = preg_replace('/^MAIL_MAILER=.*$/m', "MAIL_MAILER={$driver}", $envContent);
        } else {
            $envContent .= "\nMAIL_MAILER={$driver}\n";
        }
        
        // If using SMTP, ask for additional configuration
        if ($driver === 'smtp') {
            $host = $this->ask('SMTP Host', 'smtp.gmail.com');
            $port = $this->ask('SMTP Port', '587');
            $encryption = $this->choice('Encryption', ['tls', 'ssl', ''], 0);
            $username = $this->ask('SMTP Username (email address)');
            $password = $this->secret('SMTP Password (App Password for Gmail)');
            $fromAddress = $this->ask('From Address', $username);
            $fromName = $this->ask('From Name', 'Alumni Portal');
            $verifySSL = $this->confirm('Verify SSL?', true);
            
            // Update SMTP settings
            $envContent = preg_replace('/^MAIL_HOST=.*$/m', "MAIL_HOST={$host}", $envContent);
            $envContent = preg_replace('/^MAIL_PORT=.*$/m', "MAIL_PORT={$port}", $envContent);
            $envContent = preg_replace('/^MAIL_ENCRYPTION=.*$/m', "MAIL_ENCRYPTION={$encryption}", $envContent);
            $envContent = preg_replace('/^MAIL_USERNAME=.*$/m', "MAIL_USERNAME={$username}", $envContent);
            $envContent = preg_replace('/^MAIL_PASSWORD=.*$/m', "MAIL_PASSWORD={$password}", $envContent);
            $envContent = preg_replace('/^MAIL_FROM_ADDRESS=.*$/m', "MAIL_FROM_ADDRESS={$fromAddress}", $envContent);
            $envContent = preg_replace('/^MAIL_FROM_NAME=.*$/m', "MAIL_FROM_NAME=\"{$fromName}\"", $envContent);
            
            // Add or update SSL verification settings
            if (preg_match('/^MAIL_VERIFY_SSL=/m', $envContent)) {
                $envContent = preg_replace('/^MAIL_VERIFY_SSL=.*$/m', "MAIL_VERIFY_SSL=" . ($verifySSL ? 'true' : 'false'), $envContent);
            } else {
                $envContent .= "\nMAIL_VERIFY_SSL=" . ($verifySSL ? 'true' : 'false') . "\n";
            }
        }
        
        // Save the updated .env file
        File::put($envPath, $envContent);
        
        // Clear config cache
        $this->call('config:clear');
        
        $this->info("Mail configuration updated successfully!");
        
        // Offer to send a test email
        if ($this->confirm('Would you like to send a test email to verify the configuration?', true)) {
            $this->call('mail:test-admin-notification');
        }
        
        return 0;
    }
}
