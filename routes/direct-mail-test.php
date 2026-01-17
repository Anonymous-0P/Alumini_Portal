<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

// Direct mail test route
Route::get('/direct-mail-test', function () {
    try {
        // Log the attempt
        \Log::info('Starting direct mail test');
        
        // Get super admin email
        $superAdmin = User::where('role', 'super_admin')
                         ->where('status', 'approved')
                         ->first();
        
        if (!$superAdmin) {
            return [
                'success' => false,
                'message' => 'No super admin found'
            ];
        }
        
        // Create test user data
        $userData = [
            'id' => 999999,
            'name' => 'Direct Test User',
            'email' => 'direct-test@example.com',
            'usn' => 'DIRECT-TEST',
            'graduation_year' => date('Y'),
            'department' => 'Direct Test Department',
            'created_at' => now()->format('Y-m-d H:i:s')
        ];
        
        // Log the mail configuration
        \Log::info('Mail configuration', [
            'driver' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'from_address' => config('mail.from.address'),
            'from_name' => config('mail.from.name'),
            'to_address' => $superAdmin->email
        ]);
        
        // Send a direct email
        Mail::send('emails.simple-admin-notification', ['user' => $userData], function($message) use ($superAdmin) {
            $message->to($superAdmin->email)
                    ->subject('Direct Mail Test: New Alumni Registration');
        });
        
        \Log::info('Direct mail test completed successfully');
        
        return [
            'success' => true,
            'message' => 'Direct mail test sent successfully',
            'admin_email' => $superAdmin->email,
            'mail_driver' => config('mail.default')
        ];
    } catch (\Exception $e) {
        \Log::error('Direct mail test failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return [
            'success' => false,
            'message' => 'Failed to send direct mail test: ' . $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ];
    }
});
