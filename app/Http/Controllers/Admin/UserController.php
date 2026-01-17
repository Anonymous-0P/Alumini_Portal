<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Department;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\AlumniRegistrationStatus;

class UserController extends Controller
{
    /**
     * Display a listing of users with pagination and filters
     */
    public function index(Request $request)
    {
        // Get filter parameters
        $search = $request->get('search');
        $status = $request->get('status');
        $role = $request->get('role');
        $department = $request->get('department');
        $graduationYear = $request->get('graduation_year');
        $perPage = $request->get('per_page', 20);

        // Build query with relationships
        $query = User::with(['department', 'institution'])
            ->where('institution_id', app('current_institution'));

        // Apply search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('usn', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        // Apply status filter
        if ($status) {
            $query->where('status', $status);
        }

        // Apply role filter
        if ($role) {
            $query->where('role', $role);
        }

        // Apply department filter
        if ($department) {
            $query->where('department_id', $department);
        }

        // Apply graduation year filter
        if ($graduationYear) {
            $query->where('graduation_year', $graduationYear);
        }

        // Get paginated results
        $users = $query->orderBy('created_at', 'desc')->paginate($perPage);

        // Get statistics
        $stats = $this->getUserStats();

        // Get departments for filter dropdown
        $departments = Department::where('institution_id', app('current_institution'))->get();

        // If AJAX request, return partial view
        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.users.partials.user-table', compact('users'))->render(),
                'pagination' => view('admin.users.partials.pagination', compact('users'))->render(),
                'stats' => $stats
            ]);
        }

        return view('admin.users.index', compact('users', 'stats', 'departments'));
    }

    /**
     * Get user statistics
     */
    private function getUserStats()
    {
        $institutionId = app('current_institution');
        
        return [
            'total' => User::where('institution_id', $institutionId)->count(),
            'pending' => User::where('institution_id', $institutionId)->where('status', 'pending')->count(),
            'active' => User::where('institution_id', $institutionId)->where('status', 'approved')->count(),
            'inactive' => User::where('institution_id', $institutionId)->whereIn('status', ['rejected', 'suspended'])->count(),
        ];
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        $departments = Department::where('institution_id', app('current_institution'))->get();
        $roles = ['alumnus', 'chapter_admin', 'department_admin', 'super_admin'];
        
        return view('admin.users.create', compact('departments', 'roles'));
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:alumnus,chapter_admin,department_admin,super_admin',
            'department_id' => 'required|exists:departments,id',
            'usn' => 'nullable|string|max:20|unique:users',
            'graduation_year' => 'nullable|integer|min:1950|max:' . (date('Y') + 10),
            'phone' => 'nullable|string|max:20',
            'current_company' => 'nullable|string|max:255',
            'current_position' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'linkedin_url' => 'nullable|url|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::create([
                'institution_id' => app('current_institution'),
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'department_id' => $request->department_id,
                'usn' => $request->usn,
                'graduation_year' => $request->graduation_year,
                'phone' => $request->phone,
                'current_company' => $request->current_company,
                'current_position' => $request->current_position,
                'location' => $request->location,
                'linkedin_url' => $request->linkedin_url,
                'status' => 'approved',
                'email_verified_at' => now(),
            ]);

            // Load relationships
            $user->load('department', 'institution');

            // Log the creation activity
            \Log::info('User created successfully', [
                'user_id' => $user->id,
                'created_by' => auth()->id(),
                'user_data' => $user->only(['name', 'email', 'role', 'department_id'])
            ]);
            
            // Send email notification to the user
            try {
                // Convert user to array to avoid serialization issues
                $userData = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'usn' => $user->usn,
                    'graduation_year' => $user->graduation_year,
                    'department' => $user->department ? $user->department->name : null,
                    'status' => 'approved',
                    'created_at' => $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s'),
                    'password' => $request->password // Only for the welcome email
                ];
                
                // Use direct mail sending
                \Illuminate\Support\Facades\Mail::send('emails.user-created', [
                    'user' => $userData,
                    'password' => $request->password,
                    'additionalMessage' => null
                ], function($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Your Account Has Been Created');
                });
                
                \Log::info('Account creation email sent successfully', [
                    'user_id' => $user->id,
                    'email' => $user->email
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to send account creation email', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'User created successfully',
                'user' => $user
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to create user', [
                'error' => $e->getMessage(),
                'created_by' => auth()->id(),
                'request_data' => $request->only(['name', 'email', 'role', 'department_id'])
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create user. Please try again.'
            ], 500);
        }
    }

    /**
     * Display the specified user
     */
    public function show(User $user)
    {
        $user->load(['department', 'institution', 'rsvps.event']);
        
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit(User $user)
    {
        $departments = Department::where('institution_id', app('current_institution'))->get();
        $roles = ['alumnus', 'chapter_admin', 'department_admin', 'super_admin'];
        
        return view('admin.users.edit', compact('user', 'departments', 'roles'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:alumnus,chapter_admin,department_admin,super_admin',
            'department_id' => 'required|exists:departments,id',
            'usn' => 'nullable|string|max:20|unique:users,usn,' . $user->id,
            'graduation_year' => 'nullable|integer|min:1950|max:' . (date('Y') + 10),
            'phone' => 'nullable|string|max:20',
            'current_company' => 'nullable|string|max:255',
            'current_position' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'status' => 'required|in:pending,approved,rejected,suspended',
        ]);

        if ($validator->fails()) {
            // Handle AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            
            // Handle regular form submissions
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Store original data for comparison
            $originalData = $user->toArray();
            
            // Update user data
            $user->update($request->only([
                'name', 'email', 'role', 'department_id', 'usn', 'graduation_year',
                'phone', 'current_company', 'current_position', 'location', 
                'linkedin_url', 'status'
            ]));

            // Reload user with relationships
            $user->load('department', 'institution');

            // Log the update activity
            \Log::info('User updated successfully', [
                'user_id' => $user->id,
                'updated_by' => auth()->id(),
                'changes' => array_diff_assoc($user->toArray(), $originalData)
            ]);

            // Handle AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User updated successfully',
                    'user' => $user,
                    'redirect_url' => route('admin.users.index')
                ]);
            }

            // Handle regular form submissions - redirect to user management list
            return redirect()->route('admin.users.index')
                ->with('success', 'User updated successfully');

        } catch (\Exception $e) {
            \Log::error('Failed to update user', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'updated_by' => auth()->id()
            ]);

            // Handle AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update user. Please try again.'
                ], 500);
            }

            // Handle regular form submissions
            return redirect()->back()
                ->with('error', 'Failed to update user. Please try again.')
                ->withInput();
        }
    }

    /**
     * Remove the specified user from storage
     */
    public function destroy(User $user)
    {
        // Prevent deletion of super admin users
        if ($user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete super admin users'
            ], 403);
        }

        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete your own account'
            ], 403);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }

    /**
     * Approve a pending user
     */
    public function approve(User $user, Request $request)
    {
        // Check if the current user is a super admin
        if (auth()->user()->role !== 'super_admin') {
            return response()->json([
                'success' => false,
                'message' => 'Only super admins can approve users'
            ], 403);
        }
        
        if ($user->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'User is not pending approval'
            ], 400);
        }

        // Log the mail configuration
        \Log::info('Mail configuration before approval', [
            'driver' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'encryption' => config('mail.mailers.smtp.encryption'),
            'from_address' => config('mail.from.address'),
            'from_name' => config('mail.from.name'),
            'user_email' => $user->email
        ]);

        try {
            // Update user status
            $user->update(['status' => 'approved']);
            \Log::info('User status updated to approved', ['user_id' => $user->id, 'email' => $user->email]);
            
            // Send approval email to the user
            try {
                \Log::info('Attempting to send approval email', ['to' => $user->email]);
                
                // Force reload the user to ensure we have the latest data
                $user->refresh();
                
                // Convert user to array to avoid serialization issues
                $userData = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'usn' => $user->usn,
                    'graduation_year' => $user->graduation_year,
                    'department' => $user->department ? $user->department->name : null,
                    'status' => 'approved',
                    'created_at' => $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')
                ];
                
                // Use direct mail sending
                Mail::send('emails.alumni-registration-status', [
                    'user' => $userData,
                    'status' => 'approved',
                    'additionalMessage' => null
                ], function($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Your Alumni Registration Has Been Approved');
                });
                
                \Log::info('Approval email sent successfully', ['to' => $user->email]);
                
                // Create a notification for the user
                try {
                    \App\Models\Notification::create([
                        'user_id' => $user->id,
                        'type' => 'account_approved',
                        'title' => 'Account Approved',
                        'message' => 'Your account has been approved. You can now log in to the Alumni Portal.',
                        'data' => [
                            'approved_by' => auth()->id(),
                            'approved_at' => now()->format('Y-m-d H:i:s'),
                        ],
                        'action_url' => url('/login'),
                        'icon' => 'fas fa-check-circle',
                        'priority' => 'high'
                    ]);
                    
                    \Log::info('Notification created for user approval', ['user_id' => $user->id]);
                } catch (\Exception $notifException) {
                    // Log the error but continue with the approval process
                    \Log::error('Failed to create notification for user approval', [
                        'user_id' => $user->id,
                        'error' => $notifException->getMessage(),
                        'trace' => $notifException->getTraceAsString(),
                        'approved_by' => auth()->id()
                    ]);
                }
            } catch (\Exception $emailException) {
                // Log the error but continue with the approval process
                \Log::error('Failed to send approval email to user', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $emailException->getMessage(),
                    'trace' => $emailException->getTraceAsString(),
                    'approved_by' => auth()->id()
                ]);
            }
            
            // Log the approval
            \Log::info('User approved', [
                'user_id' => $user->id,
                'approved_by' => auth()->id(),
                'user_email' => $user->email
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'User approved successfully. An email notification has been sent.',
                'user' => $user->load('department')
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to approve user', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'approved_by' => auth()->id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve user. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject a pending user
     */
    public function reject(User $user, Request $request)
    {
        // Check if the current user is a super admin
        if (auth()->user()->role !== 'super_admin') {
            return response()->json([
                'success' => false,
                'message' => 'Only super admins can reject users'
            ], 403);
        }
        
        if ($user->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'User is not pending approval'
            ], 400);
        }
        
        try {
            // Validate rejection reason if provided
            $rejectionReason = $request->input('rejection_reason');
            
            // Update user status
            $user->update(['status' => 'rejected']);
            
            // Send rejection email to the user
            try {
                // Convert user to array to avoid serialization issues
                $userData = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'usn' => $user->usn,
                    'graduation_year' => $user->graduation_year,
                    'department' => $user->department ? $user->department->name : null,
                    'status' => 'rejected',
                    'created_at' => $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')
                ];
                
                Mail::send('emails.alumni-registration-status', [
                    'user' => $userData,
                    'status' => 'rejected',
                    'additionalMessage' => $rejectionReason
                ], function($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Your Alumni Registration Status Update');
                });
                
                \Log::info('Rejection email sent successfully', ['to' => $user->email]);
            } catch (\Exception $emailException) {
                // Log the error but continue with the rejection process
                \Log::error('Failed to send rejection email to user', [
                    'user_id' => $user->id,
                    'error' => $emailException->getMessage(),
                    'trace' => $emailException->getTraceAsString(),
                    'rejected_by' => auth()->id()
                ]);
            }
            
            // Log the rejection
            \Log::info('User rejected', [
                'user_id' => $user->id,
                'rejected_by' => auth()->id(),
                'user_email' => $user->email,
                'reason' => $rejectionReason
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'User rejected successfully. An email notification has been sent.',
                'user' => $user->load('department')
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to reject user', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'rejected_by' => auth()->id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject user. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Suspend/Unsuspend a user
     */
    public function toggleSuspension(User $user)
    {
        // Prevent suspension of super admin users
        if ($user->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot suspend super admin users'
            ], 403);
        }

        // Prevent self-suspension
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot suspend your own account'
            ], 403);
        }

        $newStatus = $user->status === 'suspended' ? 'approved' : 'suspended';
        $user->update(['status' => $newStatus]);

        $action = $newStatus === 'suspended' ? 'suspended' : 'unsuspended';

        return response()->json([
            'success' => true,
            'message' => "User {$action} successfully",
            'user' => $user->load('department')
        ]);
    }

    /**
     * Bulk actions on multiple users
     */
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:approve,reject,suspend,unsuspend,delete',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
            'rejection_reason' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $userIds = $request->user_ids;
        $action = $request->action;
        $currentUserId = auth()->id();

        // Prevent actions on self
        if (in_array($currentUserId, $userIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot perform bulk actions on your own account'
            ], 403);
        }

        // Get users and prevent actions on super admins
        $users = User::whereIn('id', $userIds)->get();
        $superAdmins = $users->where('role', 'super_admin');

        if ($superAdmins->count() > 0 && in_array($action, ['suspend', 'delete'])) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot perform this action on super admin users'
            ], 403);
        }

        $count = 0;
        foreach ($users as $user) {
            switch ($action) {
                case 'approve':
                    if ($user->status === 'pending') {
                        $user->update(['status' => 'approved']);
                        
                        // Send approval email
                        try {
                            // Convert user to array to avoid serialization issues
                            $userData = [
                                'id' => $user->id,
                                'name' => $user->name,
                                'email' => $user->email,
                                'usn' => $user->usn,
                                'graduation_year' => $user->graduation_year,
                                'department' => $user->department ? $user->department->name : null,
                                'status' => 'approved',
                                'created_at' => $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')
                            ];
                            
                            Mail::send('emails.alumni-registration-status', [
                                'user' => $userData,
                                'status' => 'approved',
                                'additionalMessage' => null
                            ], function($message) use ($user) {
                                $message->to($user->email)
                                        ->subject('Your Alumni Registration Has Been Approved');
                            });
                            
                            \Log::info('Approval email sent in bulk', ['to' => $user->email]);
                        } catch (\Exception $e) {
                            // Log the error but continue with the bulk action
                            \Log::error('Failed to send approval email in bulk action', [
                                'user_id' => $user->id,
                                'error' => $e->getMessage(),
                                'approved_by' => auth()->id()
                            ]);
                        }
                        
                        // Log the approval regardless of email success
                        \Log::info('User approved in bulk', [
                            'user_id' => $user->id,
                            'approved_by' => auth()->id(),
                            'user_email' => $user->email
                        ]);
                        
                        $count++;
                    }
                    break;
                case 'reject':
                    if ($user->status === 'pending') {
                        $user->update(['status' => 'rejected']);
                        
                        // Get rejection reason once
                        $rejectionReason = $request->input('rejection_reason');
                        
                        // Send rejection email
                        try {
                            // Convert user to array to avoid serialization issues
                            $userData = [
                                'id' => $user->id,
                                'name' => $user->name,
                                'email' => $user->email,
                                'usn' => $user->usn,
                                'graduation_year' => $user->graduation_year,
                                'department' => $user->department ? $user->department->name : null,
                                'status' => 'rejected',
                                'created_at' => $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')
                            ];
                            
                            Mail::send('emails.alumni-registration-status', [
                                'user' => $userData,
                                'status' => 'rejected',
                                'additionalMessage' => $rejectionReason
                            ], function($message) use ($user) {
                                $message->to($user->email)
                                        ->subject('Your Alumni Registration Status Update');
                            });
                            
                            \Log::info('Rejection email sent in bulk', ['to' => $user->email]);
                        } catch (\Exception $e) {
                            // Log the error but continue with the bulk action
                            \Log::error('Failed to send rejection email in bulk action', [
                                'user_id' => $user->id,
                                'error' => $e->getMessage(),
                                'rejected_by' => auth()->id()
                            ]);
                        }
                        
                        // Log the rejection regardless of email success
                        \Log::info('User rejected in bulk', [
                            'user_id' => $user->id,
                            'rejected_by' => auth()->id(),
                            'user_email' => $user->email,
                            'reason' => $rejectionReason
                        ]);
                        
                        $count++;
                    }
                    break;
                case 'suspend':
                    if (!$user->isSuperAdmin() && $user->status !== 'suspended') {
                        $user->update(['status' => 'suspended']);
                        $count++;
                    }
                    break;
                case 'unsuspend':
                    if ($user->status === 'suspended') {
                        $user->update(['status' => 'approved']);
                        $count++;
                    }
                    break;
                case 'delete':
                    if (!$user->isSuperAdmin()) {
                        $user->delete();
                        $count++;
                    }
                    break;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Bulk action completed. {$count} users affected.",
            'count' => $count
        ]);
    }

    /**
     * Export users to CSV
     */
    public function export(Request $request)
    {
        $query = User::with(['department', 'institution'])
            ->where('institution_id', app('current_institution'));

        // Apply same filters as index
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%")
                  ->orWhere('usn', 'LIKE', "%{$request->search}%");
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->role) {
            $query->where('role', $request->role);
        }

        if ($request->department) {
            $query->where('department_id', $request->department);
        }

        if ($request->graduation_year) {
            $query->where('graduation_year', $request->graduation_year);
        }

        $users = $query->get();

        $filename = 'users_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Name', 'Email', 'USN', 'Role', 'Department', 'Graduation Year',
                'Status', 'Phone', 'Current Company', 'Current Position', 
                'Location', 'LinkedIn', 'Joined Date'
            ]);

            // CSV data
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->name,
                    $user->email,
                    $user->usn,
                    ucfirst(str_replace('_', ' ', $user->role)),
                    $user->department->name ?? '',
                    $user->graduation_year,
                    ucfirst($user->status),
                    $user->phone,
                    $user->current_company,
                    $user->current_position,
                    $user->location,
                    $user->linkedin_url,
                    $user->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
