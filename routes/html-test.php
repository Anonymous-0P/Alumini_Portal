<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

// HTML test route for email sending
Route::get('/html-test-email', function () {
    try {
        $email = request('email', 'test@example.com');
        
        // Send an HTML email
        Mail::send('emails.test', [], function($message) use ($email) {
            $message->to($email)
                    ->subject('Alumni Portal - HTML Email Test');
        });
        
        // Return debug information
        return [
            'success' => true,
            'message' => 'HTML email sent successfully!',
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
