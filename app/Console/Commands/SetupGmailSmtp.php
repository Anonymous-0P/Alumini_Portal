<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SetupGmailSmtp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:setup-gmail {email?} {password?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set up Gmail SMTP configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Setting up Gmail SMTP configuration...");
        
        $envPath = base_path('.env');
        if (!File::exists($envPath)) {
            $this->error('.env file not found!');
            return 1;
        }
        
        // Get email and password
        $email = $this->argument('email');
        if (!$email) {
            $email = $this->ask('Enter your Gmail address');
        }
        
        $password = $this->argument('password');
        if (!$password) {
            $password = $this->secret('Enter your App Password (16 characters, no spaces)');
        }
        
        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email address!');
            return 1;
        }
        
        // Validate password (App Password is typically 16 characters)
        if (strlen($password) < 8) {
            $this->error('Password seems too short! App Password should be 16 characters.');
            if (!$this->confirm('Continue anyway?', false)) {
                return 1;
            }
        }
        
        $envContent = File::get($envPath);
        
        // Update mail configuration
        $envContent = preg_replace('/^MAIL_MAILER=.*$/m', "MAIL_MAILER=smtp", $envContent);
        $envContent = preg_replace('/^MAIL_HOST=.*$/m', "MAIL_HOST=smtp.gmail.com", $envContent);
        $envContent = preg_replace('/^MAIL_PORT=.*$/m', "MAIL_PORT=587", $envContent);
        $envContent = preg_replace('/^MAIL_USERNAME=.*$/m', "MAIL_USERNAME={$email}", $envContent);
        $envContent = preg_replace('/^MAIL_PASSWORD=.*$/m', "MAIL_PASSWORD={$password}", $envContent);
        $envContent = preg_replace('/^MAIL_ENCRYPTION=.*$/m', "MAIL_ENCRYPTION=tls", $envContent);
        $envContent = preg_replace('/^MAIL_FROM_ADDRESS=.*$/m', "MAIL_FROM_ADDRESS={$email}", $envContent);
        $envContent = preg_replace('/^MAIL_FROM_NAME=.*$/m', 'MAIL_FROM_NAME="Alumni Portal"', $envContent);
        
        // Add or update SSL verification settings
        if (preg_match('/^MAIL_VERIFY_SSL=/m', $envContent)) {
            $envContent = preg_replace('/^MAIL_VERIFY_SSL=.*$/m', "MAIL_VERIFY_SSL=true", $envContent);
        } else {
            $envContent .= "\nMAIL_VERIFY_SSL=true\n";
        }
        
        // Save the updated .env file
        File::put($envPath, $envContent);
        
        // Clear config cache
        $this->call('config:clear');
        
        $this->info("Gmail SMTP configuration has been set up successfully!");
        $this->info("Configuration:");
        $this->table(
            ['Setting', 'Value'],
            [
                ['Driver', 'smtp'],
                ['Host', 'smtp.gmail.com'],
                ['Port', '587'],
                ['Username', $email],
                ['Password', '********'],
                ['Encryption', 'tls'],
                ['From Address', $email],
                ['From Name', 'Alumni Portal'],
            ]
        );
        
        $this->info("\nImportant Notes:");
        $this->line("1. Make sure you've enabled 2-Step Verification on your Google account.");
        $this->line("2. The password you provided should be an App Password generated from your Google account.");
        $this->line("3. If you haven't created an App Password yet, go to:");
        $this->line("   https://myaccount.google.com/apppasswords");
        
        // Offer to send a test email
        if ($this->confirm('Would you like to send a test email?', true)) {
            $this->call('mail:test-admin-notification');
        }
        
        return 0;
    }
}
