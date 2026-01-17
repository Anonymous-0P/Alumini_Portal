<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CheckSuperAdmins extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:check-admins';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check if there are any super admin users in the system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Checking for super admin users...");
        
        $superAdmins = User::where('role', 'super_admin')
                          ->where('status', 'approved')
                          ->get();
        
        if ($superAdmins->isEmpty()) {
            $this->error("No super admin users found in the system!");
            $this->warn("This means there is no one to receive registration approval emails.");
            $this->info("Would you like to create a super admin user now? (yes/no)");
            
            $createAdmin = $this->ask("Create super admin?", 'yes');
            
            if (strtolower($createAdmin) === 'yes') {
                $name = $this->ask("Enter name");
                $email = $this->ask("Enter email");
                $password = $this->secret("Enter password (min 8 characters)");
                
                if (strlen($password) < 8) {
                    $this->error("Password must be at least 8 characters long.");
                    return 1;
                }
                
                try {
                    $admin = User::create([
                        'name' => $name,
                        'email' => $email,
                        'password' => bcrypt($password),
                        'role' => 'super_admin',
                        'status' => 'approved',
                        'institution_id' => 1, // Default institution
                    ]);
                    
                    $this->info("Super admin created successfully!");
                    $this->table(
                        ['ID', 'Name', 'Email', 'Role', 'Status'],
                        [[$admin->id, $admin->name, $admin->email, $admin->role, $admin->status]]
                    );
                    
                    return 0;
                } catch (\Exception $e) {
                    $this->error("Failed to create super admin: " . $e->getMessage());
                    return 1;
                }
            }
            
            return 1;
        }
        
        $this->info("Found " . $superAdmins->count() . " super admin users:");
        
        $tableData = [];
        foreach ($superAdmins as $admin) {
            $tableData[] = [
                $admin->id,
                $admin->name,
                $admin->email,
                $admin->role,
                $admin->status,
                $admin->created_at->format('Y-m-d H:i:s')
            ];
        }
        
        $this->table(
            ['ID', 'Name', 'Email', 'Role', 'Status', 'Created At'],
            $tableData
        );
        
        $this->info("These users will receive registration approval emails.");
        
        return 0;
    }
}
