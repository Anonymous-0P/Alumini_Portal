<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Mail;

class TestRegistrationEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:registration-email';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the registration email process';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Testing registration email process...");
        
        // Check if there are super admins
        $superAdmins = User::where('role', 'super_admin')
                          ->where('status', 'approved')
                          ->get();
        
        if ($superAdmins->isEmpty()) {
            $this->error("No super admin users found in the system!");
            $this->warn("Run 'php artisan users:check-admins' to create one.");
            return 1;
        }
        
        $this->info("Found " . $superAdmins->count() . " super admin users.");
        
        // Create a test user
        $this->info("Creating a test user...");
        
        try {
            // Create a test user that won't be saved to the database
            $testUser = new User([
                'id' => 999999, // Dummy ID
                'name' => 'Test Registration User',
                'email' => 'test-registration@example.com',
                'usn' => 'TEST-REG-123',
                'graduation_year' => date('Y'),
                'role' => 'alumnus',
                'status' => 'pending',
                'created_at' => now()
            ]);
            
            // Force the ID to be set
            $testUser->forceFill(['id' => 999999]);
            
            $this->info("Test user created.");
            
            // Test notification creation
            $this->info("Testing notification creation...");
            
            try {
                $notificationResult = Notification::createUserRegistration(
                    $testUser->id,
                    $testUser->name,
                    $testUser->email
                );
                
                $this->info("Notification creation result: " . ($notificationResult ? "Success" : "Failed"));
            } catch (\Exception $e) {
                $this->error("Failed to create notification: " . $e->getMessage());
            }
            
            // Test sending email directly
            $this->info("Testing direct email sending...");
            
            try {
                // Create user data as array
                $userData = [
                    'id' => $testUser->id,
                    'name' => $testUser->name,
                    'email' => $testUser->email,
                    'usn' => $testUser->usn,
                    'graduation_year' => $testUser->graduation_year,
                    'department' => 'Test Department',
                    'created_at' => now()->format('Y-m-d H:i:s')
                ];
                
                // Send email to first admin, BCC others
                $emails = $superAdmins->pluck('email')->toArray();
                
                Mail::send('emails.simple-admin-notification', ['user' => $userData], function($message) use ($emails) {
                    $message->to($emails[0]);
                    if (count($emails) > 1) {
                        $message->bcc(array_slice($emails, 1));
                    }
                    $message->subject('Test: New Alumni Registration Requires Approval');
                });
                
                $this->info("Direct email sent successfully!");
            } catch (\Exception $e) {
                $this->error("Failed to send direct email: " . $e->getMessage());
                $this->line("\nDetailed error information:");
                $this->line($e->getTraceAsString());
            }
            
            // Test sending email through User model
            $this->info("Testing email sending through User model...");
            
            try {
                $emailSent = $testUser->sendApprovalEmailToAdmins();
                $this->info("Email sending through User model result: " . ($emailSent ? "Success" : "Failed"));
            } catch (\Exception $e) {
                $this->error("Failed to send email through User model: " . $e->getMessage());
                $this->line("\nDetailed error information:");
                $this->line($e->getTraceAsString());
            }
            
            $this->info("All tests completed.");
            
            // Check the mail driver
            $this->info("\nMail Configuration:");
            $this->table(
                ['Setting', 'Value'],
                [
                    ['Driver', config('mail.default')],
                    ['Host', config('mail.mailers.smtp.host')],
                    ['Port', config('mail.mailers.smtp.port')],
                    ['From Address', config('mail.from.address')],
                ]
            );
            
            if (config('mail.default') === 'log') {
                $this->info("Since you're using the 'log' driver, emails are being written to the log file.");
                $this->info("Check the log file at: " . storage_path('logs/laravel.log'));
                $this->info("You can run 'php artisan mail:check-logs' to see recent mail activity.");
            }
            
            return 0;
        } catch (\Exception $e) {
            $this->error("Test failed: " . $e->getMessage());
            $this->line("\nDetailed error information:");
            $this->line($e->getTraceAsString());
            return 1;
        }
    }
}
