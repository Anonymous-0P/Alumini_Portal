<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\TemporaryPasswordMail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    /**
     * Show the forgot password form
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle forgot password request
     */
    public function sendTemporaryPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Check if user exists
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'No account found with this email address.',
            ])->withInput();
        }

        // Check if user is approved
        if ($user->status !== 'approved') {
            return back()->withErrors([
                'email' => 'Your account is not yet approved. Please contact the administrator.',
            ])->withInput();
        }

        // Generate random temporary password (10 characters: letters and numbers)
        $temporaryPassword = $this->generateTemporaryPassword();

        // Send email with temporary password FIRST
        try {
            Mail::to($user->email)->send(new TemporaryPasswordMail($user, $temporaryPassword));
            
            // Only update password after email is successfully sent
            $user->password = Hash::make($temporaryPassword);
            $user->save();
            
            return redirect()->route('login')
                ->with('success', 'A temporary password has been sent to your registered email address. Please check your inbox.');
        } catch (\Exception $e) {
            // Log the error
            \Log::error('Failed to send temporary password email: ' . $e->getMessage());
            
            // Password is NOT updated if email fails
            return back()->withErrors([
                'email' => 'Failed to send email. Please try again later or contact support.',
            ])->withInput();
        }
    }

    /**
     * Generate a random temporary password
     * 
     * @return string
     */
    private function generateTemporaryPassword()
    {
        // Generate 10 character password with uppercase, lowercase, and numbers
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        
        $password = '';
        
        // Ensure at least one of each type
        $password .= $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password .= $lowercase[random_int(0, strlen($lowercase) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        
        // Fill the rest randomly
        $allChars = $uppercase . $lowercase . $numbers;
        for ($i = 0; $i < 7; $i++) {
            $password .= $allChars[random_int(0, strlen($allChars) - 1)];
        }
        
        // Shuffle the password
        return str_shuffle($password);
    }
}
