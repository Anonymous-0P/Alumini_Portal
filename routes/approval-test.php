<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\AlumniRegistrationStatus;

Route::get('/test-approval-email', function () {
    // Only allow in local or development environment
    if (!app()->environment(['local', 'development'])) {
        abort(403, 'This route is only available in development environment');
    }
    
    $email = request('email', auth()->user() ? auth()->user()->email : 'test@example.com');
    
    // Find or create a test user
    $user = User::where('email', $email)->first();
    
    if (!$user) {
        $user = new User([
            'name' => 'Test User',
            'email' => $email,
            'usn' => 'TEST-USN-' . rand(1000, 9999),
            'graduation_year' => date('Y'),
            'role' => 'alumnus',
            'status' => 'approved',
            'institution_id' => 1,
            'department_id' => 1,
            'password' => bcrypt('password'),
        ]);
    }
    
    // Log mail configuration
    \Log::info('Mail configuration for approval test', [
        'driver' => config('mail.default'),
        'host' => config('mail.mailers.smtp.host'),
        'port' => config('mail.mailers.smtp.port'),
        'encryption' => config('mail.mailers.smtp.encryption'),
        'from_address' => config('mail.from.address'),
        'from_name' => config('mail.from.name'),
        'to_email' => $email
    ]);
    
    try {
        Mail::to($email)->send(new AlumniRegistrationStatus($user, 'approved'));
        
        return response()->json([
            'success' => true,
            'message' => 'Test approval email sent successfully!',
            'mail_config' => [
                'driver' => config('mail.default'),
                'host' => config('mail.mailers.smtp.host'),
                'port' => config('mail.mailers.smtp.port'),
                'encryption' => config('mail.mailers.smtp.encryption'),
                'from_address' => config('mail.from.address'),
                'from_name' => config('mail.from.name'),
            ]
        ]);
    } catch (\Exception $e) {
        \Log::error('Failed to send test approval email', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'email' => $email
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to send test approval email',
            'error' => $e->getMessage(),
            'mail_config' => [
                'driver' => config('mail.default'),
                'host' => config('mail.mailers.smtp.host'),
                'port' => config('mail.mailers.smtp.port'),
                'encryption' => config('mail.mailers.smtp.encryption'),
                'from_address' => config('mail.from.address'),
                'from_name' => config('mail.from.name'),
            ]
        ], 500);
    }
})->name('test.approval.email');
