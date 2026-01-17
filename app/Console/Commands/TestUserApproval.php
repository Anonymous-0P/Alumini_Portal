<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\AlumniRegistrationStatus;

class TestUserApproval extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:user-approval {email?} {--create-user : Create a test user if one does not exist}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the user approval process including email sending';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $createUser = $this->option('create-user');
        
        if (!$email) {
            $email = $this->ask('Enter the email address of the user to approve');
        }
        
        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email address!');
            return 1;
        }
        
        // Find or create a test user
        $user = User::where('email', $email)->first();
        
        if (!$user && $createUser) {
            $this->info("User with email {$email} not found. Creating a test user...");
            
            $user = User::create([
                'name' => 'Test User',
                'email' => $email,
                'usn' => 'TEST-USN-' . rand(1000, 9999),
                'graduation_year' => date('Y'),
                'role' => 'alumnus',
                'status' => 'pending',
                'institution_id' => 1,
                'department_id' => 1,
                'password' => bcrypt('password'),
            ]);
            
            $this->info("Test user created with status 'pending'");
        } elseif (!$user) {
            $this->error("User with email {$email} not found. Use --create-user option to create a test user.");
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
        
        $this->info("User details:");
        $this->table(
            ['Field', 'Value'],
            [
                ['ID', $user->id],
                ['Name', $user->name],
                ['Email', $user->email],
                ['USN', $user->usn],
                ['Status', $user->status],
            ]
        );
        
        if ($user->status !== 'pending') {
            if (!$this->confirm("User status is '{$user->status}', not 'pending'. Do you want to change it to 'pending' first?")) {
                $this->info("Proceeding with approval without changing status.");
            } else {
                $user->update(['status' => 'pending']);
                $this->info("User status changed to 'pending'");
            }
        }
        
        $this->info("Approving user and sending email...");
        
        try {
            // Update user status
            $user->update(['status' => 'approved']);
            $this->info("User status updated to 'approved'");
            
            // Convert user to array to avoid serialization issues
            $userData = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'usn' => $user->usn,
                'graduation_year' => $user->graduation_year,
                'department' => $user->department ? $user->department->name : null,
                'status' => 'approved',
                'created_at' => $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')
            ];
            
            // Send email using direct method
            Mail::send('emails.alumni-registration-status', [
                'user' => $userData,
                'status' => 'approved',
                'additionalMessage' => null
            ], function($message) use ($user) {
                $message->to($user->email)
                        ->subject('Your Alumni Registration Has Been Approved');
            });
            
            $this->info("Approval email sent successfully!");
            
            // Create notification
            try {
                \App\Models\Notification::create([
                    'user_id' => $user->id,
                    'type' => 'account_approved',
                    'title' => 'Account Approved',
                    'message' => 'Your account has been approved. You can now log in to the Alumni Portal.',
                    'data' => [
                        'approved_by' => 1, // Assuming ID 1 is a super admin
                        'approved_at' => now()->format('Y-m-d H:i:s'),
                    ],
                    'action_url' => url('/login'),
                    'icon' => 'fas fa-check-circle',
                    'priority' => 'high'
                ]);
                
                $this->info("Notification created for user");
            } catch (\Exception $e) {
                $this->error("Failed to create notification: " . $e->getMessage());
            }
            
            return 0;
        } catch (\Exception $e) {
            $this->error("Failed to approve user: " . $e->getMessage());
            $this->line("\nDetailed error information:");
            $this->line($e->getTraceAsString());
            return 1;
        }
    }
}
