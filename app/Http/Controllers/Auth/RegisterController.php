<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\Institution;
use App\Models\Department;
use App\Models\Notification;

class RegisterController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the registration form
     */
    public function showRegistrationForm()
    {
        try {
            $institutionId = app('current_institution');
            $departments = Department::where('institution_id', $institutionId)
                                    ->where('is_active', true)
                                    ->orderBy('name')
                                    ->get();
            
            return view('auth.register', compact('departments'));
        } catch (\Exception $e) {
            // Fallback to empty departments if there's an issue
            return view('auth.register', ['departments' => collect()]);
        }
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        // Get current institution
        $institutionId = app('current_institution');
        
        // Check if USN already exists for this institution
        $existingUser = User::where('usn', $request->usn)
                           ->where('institution_id', $institutionId)
                           ->first();

        if ($existingUser) {
            return redirect()->back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['usn' => 'This USN is already registered.']);
        }

        // Check if email already exists
        $existingEmail = User::where('email', $request->email)->first();
        if ($existingEmail) {
            return redirect()->back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'This email is already registered.']);
        }

        $user = $this->create($request->all());
        
        // Log successful user creation
        \Log::info('New user registered', [
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'usn' => $user->usn,
            'department_id' => $user->department_id,
            'mail_driver' => config('mail.default'),
            'mail_host' => config('mail.mailers.smtp.host'),
        ]);
        
        // Create notification for super admins
        try {
            Notification::createUserRegistration($user->id, $user->name, $user->email);
            \Log::info('Created notification for super admins about new registration', [
                'user_id' => $user->id
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to create notification during registration', [
                'error' => $e->getMessage(),
                'user_id' => $user->id
            ]);
        }
        
        // Send email notification to super admins
        try {
            $emailSent = $user->sendApprovalEmailToAdmins();
            \Log::info('Email notification status', [
                'email_sent' => $emailSent,
                'user_id' => $user->id
            ]);
            
            // Try a direct email approach as fallback
            if (!$emailSent) {
                $superAdmins = User::where('role', 'super_admin')
                                 ->where('status', 'approved')
                                 ->where('institution_id', $institutionId)
                                 ->pluck('email')
                                 ->toArray();
                
                if (!empty($superAdmins)) {
                    \Log::info('Attempting direct email to super admins as fallback', [
                        'admin_count' => count($superAdmins),
                        'user_id' => $user->id
                    ]);
                    
                    $userData = [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'usn' => $user->usn,
                        'graduation_year' => $user->graduation_year,
                        'department' => $user->department ? $user->department->name : null,
                        'created_at' => $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')
                    ];
                    
                    Mail::send('emails.simple-admin-notification', ['user' => $userData], function($message) use ($superAdmins, $userData) {
                        $message->to($superAdmins[0]);
                        if (count($superAdmins) > 1) {
                            $message->bcc(array_slice($superAdmins, 1));
                        }
                        $message->subject('New Alumni Registration Requires Approval - ' . $userData['name']);
                    });
                    
                    \Log::info('Fallback email sent successfully', [
                        'user_id' => $user->id,
                        'admin_count' => count($superAdmins)
                    ]);
                }
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send email during registration', [
                'error' => $e->getMessage(),
                'error_trace' => $e->getTraceAsString(),
                'user_id' => $user->id
            ]);
        }

        // Redirect to login page with pending message
        return redirect()->route('login')
            ->with('success', 'Registration completed successfully! Your account is pending admin approval. You will receive an email once your account is approved.');
    }

    /**
     * Get a validator for an incoming registration request
     */
    protected function validator(array $data)
    {
        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'usn' => ['required', 'string', 'max:20'],
            'graduation_year' => ['required', 'integer', 'min:1990', 'max:' . (date('Y') + 10)],
            'department_id' => ['required', 'integer'],
            'phone' => ['nullable', 'string', 'max:15'],
            'current_company' => ['nullable', 'string', 'max:255'],
            'current_position' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
        ], [
            'usn.required' => 'University Serial Number (USN) is required.',
            'graduation_year.required' => 'Graduation year is required.',
            'department_id.required' => 'Please select your department.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);
        
        if ($validator->fails()) {
            throw ValidationException::withMessages($validator->errors()->toArray());
        }
        
        return $validator;
    }

    /**
     * Create a new user instance after a valid registration
     */
    protected function create(array $data)
    {
        // Log the registration attempt
        \Log::info('Creating new user', [
            'name' => $data['name'],
            'email' => $data['email'],
            'usn' => strtoupper($data['usn']),
            'graduation_year' => $data['graduation_year'],
            'department_id' => $data['department_id'],
        ]);
        
        try {
            $user = User::create([
                'institution_id' => app('current_institution'),
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'usn' => strtoupper($data['usn']),
                'graduation_year' => $data['graduation_year'],
                'department_id' => $data['department_id'],
                'role' => 'alumnus', // Default role
                'status' => 'pending', // Require admin approval
                'phone' => $data['phone'] ?? null,
                'current_company' => $data['current_company'] ?? null,
                'current_position' => $data['current_position'] ?? null,
                'location' => $data['location'] ?? null,
                'linkedin_url' => $data['linkedin_url'] ?? null,
            ]);
            
            // Log successful user creation
            \Log::info('User created successfully', [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]);
            
            return $user;
        } catch (\Exception $e) {
            // Log the error
            \Log::error('Failed to create user', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $data,
            ]);
            
            throw $e; // Re-throw the exception to be handled by the caller
        }
    }

    /**
     * Show registration pending page
     */
    public function showPendingPage()
    {
        return view('auth.pending');
    }

    /**
     * Validate USN format (AJAX endpoint)
     */
    public function validateUsn(Request $request)
    {
        $request->validate([
            'usn' => 'required|string'
        ]);

        $institutionId = app('current_institution');
        $usn = strtoupper($request->usn);

        // Check if USN already exists
        $exists = User::where('usn', $usn)
                     ->where('institution_id', $institutionId)
                     ->exists();

        if ($exists) {
            return response()->json([
                'valid' => false,
                'message' => 'This USN is already registered.'
            ]);
        }

        // Basic USN format validation (can be customized per institution)
        $pattern = '/^[0-9]{1}[A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/';
        
        if (!preg_match($pattern, $usn)) {
            return response()->json([
                'valid' => false,
                'message' => 'Invalid USN format. Expected format: 1MS20CS001'
            ]);
        }

        return response()->json([
            'valid' => true,
            'message' => 'USN is valid and available.'
        ]);
    }

    /**
     * Get departments for the current institution (AJAX endpoint)
     */
    public function getDepartments()
    {
        $institutionId = app('current_institution');
        $departments = Department::where('institution_id', $institutionId)
                                ->where('is_active', true)
                                ->orderBy('name')
                                ->get(['id', 'name', 'code']);

        return response()->json($departments);
    }
}
