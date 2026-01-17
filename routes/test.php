<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\MailTestController;
use App\Mail\AlumniRegistrationApproval;
use App\Models\User;

// Simple test route for email sending
Route::get('/test-email', function () {
    try {
        // Create a test user with a dummy ID
        $user = new User([
            'id' => 999999, // Dummy ID for testing
            'name' => 'Test User',
            'email' => 'admin@example.com', // Change this to your email
            'usn' => 'TEST123',
            'graduation_year' => date('Y'),
            'role' => 'alumnus',
            'status' => 'pending',
            'created_at' => now()
        ]);
        
        // Force the ID to be set (normally this would be set by the database)
        $user->forceFill(['id' => 999999]);
        
        // Send test email
        Mail::to('admin@example.com')->send(new AlumniRegistrationApproval($user));
        
        // Return debug information
        return [
            'success' => true,
            'message' => 'Email sent successfully!',
            'mail_config' => [
                'driver' => config('mail.default'),
                'host' => config('mail.mailers.smtp.host'),
                'port' => config('mail.mailers.smtp.port'),
                'from_address' => config('mail.from.address'),
                'from_name' => config('mail.from.name'),
            ],
            'php_info' => [
                'mail_enabled' => function_exists('mail'),
                'openssl_enabled' => extension_loaded('openssl'),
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

// Advanced mail testing routes
Route::get('/mail-test', [MailTestController::class, 'index'])->name('mail.test');
Route::post('/mail-test/send', [MailTestController::class, 'sendTest'])->name('mail.test.send');
Route::get('/mail-test/log', [MailTestController::class, 'viewLog'])->name('mail.test.log');
