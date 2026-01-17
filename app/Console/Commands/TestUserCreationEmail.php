<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestUserCreationEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:user-creation-email {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test sending a user creation email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        if (!$email) {
            $email = $this->ask('Enter the email address to send the test user creation email to');
        }
        
        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email address!');
            return 1;
        }
        
        $this->info("Mail Configuration:");
        $this->table(
            ['Setting', 'Value'],
            [
                ['Driver', config('mail.default')],
                ['Host', config('mail.mailers.smtp.host')],
                ['Port', config('mail.mailers.smtp.port')],
                ['Encryption', config('mail.mailers.smtp.encryption')],
                ['From Address', config('mail.from.address')],
                ['From Name', config('mail.from.name')],
            ]
        );
        
        $this->info("Sending test user creation email to {$email}...");
        
        try {
            // Create test user data
            $userData = [
                'id' => 999,
                'name' => 'Test User',
                'email' => $email,
                'role' => 'department_admin',
                'department' => 'Computer Science',
                'status' => 'approved',
                'created_at' => now()->format('Y-m-d H:i:s')
            ];
            
            // Send email
            Mail::send('emails.user-created', [
                'user' => $userData,
                'password' => 'TestPassword123',
                'additionalMessage' => null
            ], function($message) use ($email) {
                $message->to($email)
                        ->subject('Your Account Has Been Created');
            });
            
            $this->info("Test user creation email sent successfully!");
            return 0;
        } catch (\Exception $e) {
            $this->error("Failed to send test email: " . $e->getMessage());
            $this->line("\nDetailed error information:");
            $this->line($e->getTraceAsString());
            return 1;
        }
    }
}
