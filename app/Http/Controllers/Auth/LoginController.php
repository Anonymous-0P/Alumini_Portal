<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        // Check if user exists
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return redirect()->back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', 'No account found with this email address.');
        }

        // Check if user is approved
        if ($user->status === 'pending') {
            return redirect()->back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', 'Your account is pending approval. Please wait for admin approval.');
        }

        if ($user->status === 'rejected') {
            return redirect()->back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', 'Your account has been rejected. Please contact admin for more information.');
        }

        if ($user->status === 'suspended') {
            return redirect()->back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', 'Your account has been suspended. Please contact admin.');
        }

        // Attempt authentication
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Update last login timestamp
            $user->update(['last_login_at' => now()]);

            // Redirect based on user role
            return $this->redirectBasedOnRole(Auth::user());
        }

        return redirect()->back()
            ->withInput($request->only('email', 'remember'))
            ->with('error', 'The provided credentials do not match our records.');
    }

    /**
     * Redirect user based on their role
     */
    protected function redirectBasedOnRole($user)
    {
        if ($user->isSuperAdmin()) {
            return redirect()->intended('/admin/super')->with('success', 'Welcome back, Super Admin!');
        }

        if ($user->isDepartmentAdmin()) {
            return redirect()->intended('/admin/department')->with('success', 'Welcome back, Department Admin!');
        }

        if ($user->isChapterAdmin()) {
            return redirect()->intended('/admin')->with('success', 'Welcome back, Chapter Admin!');
        }

        // Default redirect for alumni and other users
        return redirect()->intended('/dashboard')->with('success', 'Welcome back!');
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        // Update last logout timestamp
        if (Auth::check()) {
            Auth::user()->update(['last_logout_at' => now()]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out successfully.');
    }

    /**
     * Handle AJAX login for mobile/API
     */
    public function ajaxLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        if ($user->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Account not approved'
            ], 403);
        }

        Auth::login($user, $request->boolean('remember'));
        $user->update(['last_login_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'redirect_url' => $this->getRedirectUrl($user)
        ]);
    }

    /**
     * Get redirect URL for AJAX response
     */
    protected function getRedirectUrl($user)
    {
        if ($user->isSuperAdmin()) {
            return '/admin/super';
        }

        if ($user->isDepartmentAdmin()) {
            return '/admin/department';
        }

        if ($user->isChapterAdmin()) {
            return '/admin';
        }

        return '/dashboard';
    }
}
