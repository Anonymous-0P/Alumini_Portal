<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class TestSuperAdminEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:test-admin-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test email to all super admins';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Finding super admin users...");
        
        $superAdmins = User::where('role', 'super_admin')
                          ->where('status', 'approved')
                          ->get();
        
        if ($superAdmins->isEmpty()) {
            $this->error("No super admin users found in the system!");
            $this->warn("Run 'php artisan users:check-admins' to create one.");
            return 1;
        }
        
        $this->info("Found " . $superAdmins->count() . " super admin users:");
        
        $tableData = [];
        $emails = [];
        foreach ($superAdmins as $admin) {
            $tableData[] = [
                $admin->id,
                $admin->name,
                $admin->email,
            ];
            $emails[] = $admin->email;
        }
        
        $this->table(['ID', 'Name', 'Email'], $tableData);
        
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
        
        $this->info("Sending test email to all super admins...");
        
        try {
            // Create test user data
            $userData = [
                'id' => 999999,
                'name' => 'Test User',
                'email' => 'test@example.com',
                'usn' => 'TEST123',
                'graduation_year' => date('Y'),
                'department' => 'Test Department',
                'created_at' => now()->format('Y-m-d H:i:s')
            ];
            
            // Send email to first admin, BCC others
            Mail::send('emails.simple-admin-notification', ['user' => $userData], function($message) use ($emails) {
                $message->to($emails[0]);
                if (count($emails) > 1) {
                    $message->bcc(array_slice($emails, 1));
                }
                $message->subject('Test: New Alumni Registration Requires Approval');
            });
            
            $this->info("Test email sent successfully!");
            return 0;
        } catch (\Exception $e) {
            $this->error("Failed to send test email: " . $e->getMessage());
            $this->line("\nDetailed error information:");
            $this->line($e->getTraceAsString());
            return 1;
        }
    }
}
