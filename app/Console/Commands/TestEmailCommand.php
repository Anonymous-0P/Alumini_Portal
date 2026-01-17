<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\AlumniRegistrationApproval;
use App\Mail\AlumniRegistrationStatus;
use App\Models\User;

class TestEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test {email} {type=approval : The type of email to send (approval, approved, rejected)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test email to verify email configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $type = $this->argument('type');
        
        // Create a test user
        $user = new User([
            'name' => 'Test User',
            'email' => $email,
            'usn' => 'TEST123',
            'graduation_year' => date('Y'),
            'role' => 'alumnus',
            'status' => 'pending',
            'created_at' => now()
        ]);
        
        $this->info("Sending test {$type} email to {$email}...");
        
        try {
            switch ($type) {
                case 'approval':
                    Mail::to($email)->send(new AlumniRegistrationApproval($user));
                    break;
                case 'approved':
                    Mail::to($email)->send(new AlumniRegistrationStatus($user, 'approved'));
                    break;
                case 'rejected':
                    Mail::to($email)->send(new AlumniRegistrationStatus($user, 'rejected', 'This is a test rejection message.'));
                    break;
                default:
                    $this->error("Invalid email type: {$type}");
                    return 1;
            }
            
            $this->info("Test email sent successfully!");
            return 0;
        } catch (\Exception $e) {
            $this->error("Failed to send email: " . $e->getMessage());
            return 1;
        }
    }
}
