<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\SimpleTestMail;

// Simple test route for email sending with a non-model based mailable
Route::get('/simple-mail-test', function () {
    try {
        $email = request('email', 'test@example.com');
        $type = request('type', 'approval');
        
        // Create user data as an array (not a model)
        $userData = [
            'name' => 'Test User',
            'email' => $email,
            'usn' => 'TEST123',
            'graduation_year' => date('Y'),
            'role' => 'alumnus',
            'status' => 'pending',
        ];
        
        // Send email using the SimpleTestMail class
        Mail::to($email)->send(new SimpleTestMail(
            $userData, 
            $type, 
            $type === 'rejected' ? 'This is a test rejection message.' : null
        ));
        
        // Return debug information
        return [
            'success' => true,
            'message' => 'Simple test mail sent successfully!',
            'mail_config' => [
                'driver' => config('mail.default'),
                'host' => config('mail.mailers.smtp.host'),
                'port' => config('mail.mailers.smtp.port'),
                'from_address' => config('mail.from.address'),
                'from_name' => config('mail.from.name'),
            ]
        ];
    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => 'Failed to send email: ' . $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ];
    }
});
