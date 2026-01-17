<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\AlumniRegistrationStatus;

class TestApprovalEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:approval-email {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test sending an approval email to a user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        if (!$email) {
            $email = $this->ask('Enter the email address to send the test approval email to');
        }
        
        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email address!');
            return 1;
        }
        
        // Find or create a test user
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->info("User with email {$email} not found. Creating a test user...");
            
            $user = new User([
                'name' => 'Test User',
                'email' => $email,
                'usn' => 'TEST-USN-' . rand(1000, 9999),
                'graduation_year' => date('Y'),
                'role' => 'alumnus',
                'status' => 'approved',
                'institution_id' => 1,
                'department_id' => 1,
                'password' => bcrypt('password'),
            ]);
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
        
        $this->info("Sending test approval email to {$email}...");
        
        try {
            Mail::to($email)->send(new AlumniRegistrationStatus($user, 'approved'));
            $this->info("Test approval email sent successfully!");
            return 0;
        } catch (\Exception $e) {
            $this->error("Failed to send test approval email: " . $e->getMessage());
            $this->line("\nDetailed error information:");
            $this->line($e->getTraceAsString());
            return 1;
        }
    }
}
