<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

// Simple test route for email sending without model serialization
Route::get('/simple-test-email', function () {
    try {
        $email = request('email', 'test@example.com');
        
        // Send a very simple email
        Mail::raw('This is a very simple test email from Alumni Portal.', function($message) use ($email) {
            $message->to($email)
                    ->subject('Alumni Portal - Simple Email Test');
        });
        
        // Return debug information
        return [
            'success' => true,
            'message' => 'Simple email sent successfully!',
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
