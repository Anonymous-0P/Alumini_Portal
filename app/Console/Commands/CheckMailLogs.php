<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CheckMailLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:check-logs {--lines=50}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check mail logs for email activity';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $lines = $this->option('lines');
        $logPath = storage_path('logs/laravel.log');
        
        if (!File::exists($logPath)) {
            $this->error('Log file not found!');
            return 1;
        }
        
        $this->info("Checking last {$lines} lines of log file for mail activity...");
        
        // Get the last N lines of the log file
        $command = "tail -n {$lines} {$logPath} | grep -i -E 'mail|email|smtp'";
        $output = shell_exec($command);
        
        if (empty($output)) {
            $this->warn("No mail activity found in the last {$lines} lines of the log file.");
            
            // Check if there are any errors related to mail
            $this->info("Checking for mail errors...");
            $errorCommand = "tail -n {$lines} {$logPath} | grep -i -E 'error|exception|failed'";
            $errorOutput = shell_exec($errorCommand);
            
            if (!empty($errorOutput)) {
                $this->error("Found potential errors:");
                $this->line($errorOutput);
            } else {
                $this->info("No errors found in the log file.");
            }
            
            return 0;
        }
        
        $this->info("Found mail activity:");
        $this->line($output);
        
        return 0;
    }
}
