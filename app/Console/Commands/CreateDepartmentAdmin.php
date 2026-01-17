<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class CreateDepartmentAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create-department-admin {name} {email} {password} {department_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new department admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $email = $this->argument('email');
        $password = $this->argument('password');
        $departmentId = $this->argument('department_id');
        
        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email address!');
            return 1;
        }
        
        // Check if user already exists
        if (User::where('email', $email)->exists()) {
            $this->error("User with email {$email} already exists!");
            return 1;
        }
        
        // If department_id is not provided, list departments and ask user to select one
        if (!$departmentId) {
            $departments = Department::all();
            
            if ($departments->isEmpty()) {
                $this->error('No departments found. Please create a department first.');
                return 1;
            }
            
            $this->info('Available departments:');
            $departmentOptions = [];
            
            foreach ($departments as $department) {
                $departmentOptions[$department->id] = "{$department->id}: {$department->name}";
            }
            
            $departmentId = $this->choice(
                'Select a department for this admin:',
                $departmentOptions
            );
            
            // Extract the ID from the selected option
            $departmentId = (int) substr($departmentId, 0, strpos($departmentId, ':'));
        }
        
        // Verify department exists
        $department = Department::find($departmentId);
        if (!$department) {
            $this->error("Department with ID {$departmentId} not found!");
            return 1;
        }
        
        $this->info("Creating department admin for: {$department->name}");
        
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
        
        try {
            // Create the user
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'department_admin',
                'department_id' => $departmentId,
                'institution_id' => $department->institution_id,
                'status' => 'approved',
                'email_verified_at' => now(),
            ]);
            
            $this->info("Department admin created successfully!");
            $this->table(
                ['ID', 'Name', 'Email', 'Role', 'Department'],
                [[$user->id, $user->name, $user->email, $user->role, $department->name]]
            );
            
            // Send email notification
            $this->info("Sending welcome email to {$email}...");
            
            try {
                // Convert user to array to avoid serialization issues
                $userData = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'department' => $department->name,
                    'status' => 'approved',
                    'created_at' => $user->created_at->format('Y-m-d H:i:s')
                ];
                
                // Send email
                Mail::send('emails.user-created', [
                    'user' => $userData,
                    'password' => $password,
                    'additionalMessage' => null
                ], function($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Your Account Has Been Created');
                });
                
                $this->info("Welcome email sent successfully!");
            } catch (\Exception $e) {
                $this->error("Failed to send welcome email: " . $e->getMessage());
            }
            
            return 0;
        } catch (\Exception $e) {
            $this->error("Failed to create department admin: " . $e->getMessage());
            return 1;
        }
    }
}
