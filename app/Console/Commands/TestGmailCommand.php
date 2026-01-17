<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestGmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:test-gmail {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Gmail SMTP configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info("Testing Gmail SMTP configuration...");
        $this->info("Sending to: {$email}");
        
        // Display extended mail configuration
        $this->info("Mail Configuration:");
        $this->table(
            ['Setting', 'Value'],
            [
                ['Driver', config('mail.default')],
                ['Host', config('mail.mailers.smtp.host')],
                ['Port', config('mail.mailers.smtp.port')],
                ['Encryption', config('mail.mailers.smtp.encryption')],
                ['Username', config('mail.mailers.smtp.username')],
                ['Password', config('mail.mailers.smtp.password') ? '******' : 'Not set'],
                ['From Address', config('mail.from.address')],
                ['From Name', config('mail.from.name')],
                ['Verify SSL', config('mail.mailers.smtp.verify_peer') ? 'Yes' : 'No'],
                ['Auth Mode', config('mail.mailers.smtp.auth_mode') ?: 'Default'],
            ]
        );
        
        // Display PHP mail capabilities
        $this->info("\nPHP Mail Capabilities:");
        $this->table(
            ['Feature', 'Status'],
            [
                ['PHP Version', phpversion()],
                ['OpenSSL Extension', extension_loaded('openssl') ? 'Loaded' : 'Not loaded'],
                ['mail() Function', function_exists('mail') ? 'Available' : 'Not available'],
                ['SMTP Support', function_exists('fsockopen') ? 'Available' : 'Not available'],
            ]
        );
        
        try {
            $this->info("\nAttempting to send test email...");
            
            Mail::raw('This is a test email from Alumni Portal to verify Gmail SMTP configuration is working.', function($message) use ($email) {
                $message->to($email)
                        ->subject('Alumni Portal - Gmail SMTP Test');
            });
            
            $this->info("\n✅ Test email sent successfully!");
            return 0;
        } catch (\Exception $e) {
            $this->error("\n❌ Failed to send test email: " . $e->getMessage());
            
            // Provide troubleshooting tips based on the error
            $errorMsg = strtolower($e->getMessage());
            
            $this->line("\n🔍 Troubleshooting Tips:");
            
            if (strpos($errorMsg, 'could not connect') !== false || strpos($errorMsg, 'connection failed') !== false) {
                $this->line(" - Check if your hosting provider blocks outgoing SMTP connections");
                $this->line(" - Verify the host and port are correct");
                $this->line(" - Try using port 465 with SSL encryption instead of port 587 with TLS");
            }
            
            if (strpos($errorMsg, 'authentication') !== false || strpos($errorMsg, 'username and password') !== false) {
                $this->line(" - For Gmail, you need to use an App Password if 2FA is enabled");
                $this->line(" - Verify your username and password are correct");
                $this->line(" - Make sure you're using your full email address as the username");
            }
            
            if (strpos($errorMsg, 'ssl') !== false || strpos($errorMsg, 'tls') !== false) {
                $this->line(" - Try changing MAIL_ENCRYPTION from 'tls' to 'ssl' or vice versa");
                $this->line(" - Consider setting MAIL_VERIFY_SSL=false in your .env file");
            }
            
            $this->line("\nDetailed error information:");
            $this->line($e->getTraceAsString());
            
            $this->line("\n💡 Alternative: Use the log driver for development");
            $this->line("   Set MAIL_MAILER=log in your .env file");
            
            return 1;
        }
    }
}
