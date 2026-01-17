<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\AlumniRegistrationApproval;
use App\Mail\AlumniRegistrationStatus;
use App\Models\User;

class MailTestController extends Controller
{
    /**
     * Display mail configuration and testing options
     */
    public function index()
    {
        $mailConfig = [
            'driver' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'encryption' => config('mail.mailers.smtp.encryption'),
            'username' => config('mail.mailers.smtp.username') ? '******' : null,
            'password' => config('mail.mailers.smtp.password') ? '******' : null,
            'from_address' => config('mail.from.address'),
            'from_name' => config('mail.from.name'),
        ];
        
        $phpInfo = [
            'mail_enabled' => function_exists('mail'),
            'openssl_enabled' => extension_loaded('openssl'),
            'php_version' => phpversion(),
        ];
        
        return view('mail-test', compact('mailConfig', 'phpInfo'));
    }
    
    /**
     * Send a test email
     */
    public function sendTest(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'type' => 'required|in:approval,approved,rejected',
        ]);
        
        $email = $request->input('email');
        $type = $request->input('type');
        
        try {
            // Send a simple test email instead of using the complex mailable classes
            // This avoids issues with model serialization
            $subject = match($type) {
                'approval' => 'Test: New Alumni Registration Requires Approval',
                'approved' => 'Test: Your Alumni Registration Has Been Approved',
                'rejected' => 'Test: Your Alumni Registration Has Been Rejected',
                default => 'Test Email from Alumni Portal',
            };
            
            $content = match($type) {
                'approval' => 'This is a test email simulating an admin notification for a new alumni registration.',
                'approved' => 'This is a test email simulating an approval notification to an alumni.',
                'rejected' => 'This is a test email simulating a rejection notification to an alumni with message: "This is a test rejection message."',
                default => 'This is a test email from the Alumni Portal.',
            };
            
            Mail::raw($content, function($message) use ($email, $subject) {
                $message->to($email)
                        ->subject($subject);
            });
            
            return back()->with('success', "Simple test email of type '{$type}' sent to {$email}!");
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send email: ' . $e->getMessage());
        }
    }
    
    /**
     * Display mail log (if using log driver)
     */
    public function viewLog()
    {
        $logPath = storage_path('logs/laravel.log');
        $logContent = '';
        
        if (file_exists($logPath)) {
            // Get last 100 lines of log file
            $file = new \SplFileObject($logPath, 'r');
            $file->seek(PHP_INT_MAX);
            $totalLines = $file->key();
            
            $lines = [];
            $startLine = max(0, $totalLines - 100);
            
            $file->seek($startLine);
            
            while (!$file->eof()) {
                $line = $file->current();
                if (strpos($line, 'mail') !== false || strpos($line, 'Mail') !== false || strpos($line, 'smtp') !== false) {
                    $lines[] = $line;
                }
                $file->next();
            }
            
            $logContent = implode('', $lines);
        } else {
            $logContent = 'Log file not found.';
        }
        
        return view('mail-log', compact('logContent'));
    }
}
