<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SetMailLogDriver extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:use-log';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Configure mail to use the log driver for development';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $envPath = base_path('.env');
        
        if (!File::exists($envPath)) {
            $this->error('.env file not found!');
            return 1;
        }
        
        $envContent = File::get($envPath);
        
        // Check if MAIL_MAILER is already set to log
        if (preg_match('/^MAIL_MAILER=log/m', $envContent)) {
            $this->info('Mail driver is already set to log.');
            return 0;
        }
        
        // Replace or add MAIL_MAILER setting
        if (preg_match('/^MAIL_MAILER=/m', $envContent)) {
            $envContent = preg_replace('/^MAIL_MAILER=.*$/m', 'MAIL_MAILER=log', $envContent);
        } else {
            $envContent .= "\nMAIL_MAILER=log\n";
        }
        
        // Save the updated .env file
        File::put($envPath, $envContent);
        
        // Clear config cache
        $this->call('config:clear');
        
        $this->info('Mail driver has been set to log.');
        $this->info('Emails will now be written to the log file instead of being sent.');
        $this->info('You can view them at: ' . storage_path('logs/laravel.log'));
        
        return 0;
    }
}
