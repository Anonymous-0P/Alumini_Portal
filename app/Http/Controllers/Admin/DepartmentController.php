<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Event;
use App\Models\Department;
use App\Models\Job;
use App\Models\EventRsvp;

class DepartmentController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', 'role:department_admin']);
    }

    /**
     * Display the department admin dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        $department = $user->department;
        
        if (!$department) {
            return redirect()->route('dashboard')->with('error', 'You are not assigned to any department.');
        }
        
        $data = [
            'department' => $department,
            'stats' => $this->getDepartmentStats($department),
            'recentEvents' => $this->getDepartmentEvents($department),
            'recentAlumni' => $this->getDepartmentAlumni($department),
            'pendingApprovals' => $this->getPendingApprovals($department),
        ];
        
        return view('admin.department.index', $data);
    }
    
    /**
     * Get department statistics
     *
     * @param \App\Models\Department $department
     * @return array
     */
    private function getDepartmentStats($department)
    {
        return [
            'total_alumni' => User::where('department_id', $department->id)
                ->where('role', 'alumnus')
                ->where('status', 'approved')
                ->count(),
            'pending_approvals' => User::where('department_id', $department->id)
                ->where('status', 'pending')
                ->count(),
            'department_events' => Event::where(function($query) use ($department) {
                $query->where('department_id', $department->id)
                      ->orWhere(function($q) use ($department) {
                          $q->where('target_id', $department->id)
                            ->where('target_type', 'department');
                      });
            })->count(),
            'upcoming_events' => Event::where(function($query) use ($department) {
                $query->where('department_id', $department->id)
                      ->orWhere(function($q) use ($department) {
                          $q->where('target_id', $department->id)
                            ->where('target_type', 'department');
                      });
            })->where('start_at', '>=', now())
              ->count(),
        ];
    }
    
    /**
     * Get department events
     *
     * @param \App\Models\Department $department
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getDepartmentEvents($department)
    {
        // First try to get events by department_id
        $events = Event::where('department_id', $department->id)
            ->orderBy('start_at', 'desc')
            ->limit(5)
            ->get();
            
        // If no events found, try to get events by target_id and target_type
        if ($events->isEmpty()) {
            $events = Event::where(function($query) use ($department) {
                $query->where('department_id', $department->id)
                      ->orWhere(function($q) use ($department) {
                          $q->where('target_id', $department->id)
                            ->where('target_type', 'department');
                      });
            })
            ->orderBy('start_at', 'desc')
            ->limit(5)
            ->get();
        }
        
        return $events;
    }
    
    /**
     * Get department alumni
     *
     * @param \App\Models\Department $department
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getDepartmentAlumni($department)
    {
        return User::where('department_id', $department->id)
            ->where('role', 'alumnus')
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }
    
    /**
     * Get pending approvals for department
     *
     * @param \App\Models\Department $department
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getPendingApprovals($department)
    {
        return User::where('department_id', $department->id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }
    
    /**
     * Display alumni list for the department
     *
     * @return \Illuminate\Http\Response
     */
    public function alumni(Request $request)
    {
        $user = Auth::user();
        $department = $user->department;
        
        if (!$department) {
            return redirect()->route('admin.department.index')->with('error', 'You are not assigned to any department.');
        }
        
        $query = User::where('department_id', $department->id)
            ->where('role', 'alumnus');
            
        // Apply filters
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'approved'); // Default to approved users
        }
        
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('usn', 'like', "%{$search}%");
            });
        }
        
        if ($request->has('graduation_year') && !empty($request->graduation_year)) {
            $query->where('graduation_year', $request->graduation_year);
        }
        
        // Get paginated results
        $alumni = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();
            
        // Get graduation years for filter
        $graduationYears = User::where('department_id', $department->id)
            ->where('role', 'alumnus')
            ->whereNotNull('graduation_year')
            ->distinct()
            ->orderBy('graduation_year', 'desc')
            ->pluck('graduation_year');
            
        return view('admin.department.alumni', [
            'department' => $department,
            'alumni' => $alumni,
            'graduationYears' => $graduationYears,
            'filters' => $request->only(['search', 'status', 'graduation_year']),
        ]);
    }
    
    /**
     * Display events list for the department
     *
     * @return \Illuminate\Http\Response
     */
    public function events(Request $request)
    {
        $user = Auth::user();
        $department = $user->department;
        
        if (!$department) {
            return redirect()->route('admin.department.index')->with('error', 'You are not assigned to any department.');
        }
        
        $query = Event::where(function($query) use ($department) {
            $query->where('department_id', $department->id)
                  ->orWhere(function($q) use ($department) {
                      $q->where('target_id', $department->id)
                        ->where('target_type', 'department');
                  });
        });
            
        // Apply filters
        if ($request->has('status') && !empty($request->status)) {
            if ($request->status === 'upcoming') {
                $query->where('start_at', '>=', now());
            } elseif ($request->status === 'past') {
                $query->where('start_at', '<', now());
            }
        }
        
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }
        
        // Get paginated results
        $events = $query->orderBy('start_at', 'desc')
            ->paginate(10)
            ->withQueryString();
            
        return view('admin.department.events', [
            'department' => $department,
            'events' => $events,
            'filters' => $request->only(['search', 'status']),
        ]);
    }
    
    /**
     * Display event attendees
     *
     * @param \App\Models\Event $event
     * @return \Illuminate\Http\Response
     */
    public function eventAttendees(Event $event)
    {
        $user = Auth::user();
        $department = $user->department;
        
        // Check if event belongs to department
        $belongsToDepartment = false;
        
        if ($event->department_id == $department->id) {
            $belongsToDepartment = true;
        } elseif ($event->target_type == 'department' && $event->target_id == $department->id) {
            $belongsToDepartment = true;
        }
        
        if (!$belongsToDepartment) {
            return redirect()->route('admin.department.events')
                ->with('error', 'You do not have permission to view this event.');
        }
        
        $attendees = EventRsvp::where('event_id', $event->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.department.event-attendees', [
            'department' => $department,
            'event' => $event,
            'attendees' => $attendees,
        ]);
    }
    
    /**
     * Display user approval page
     *
     * @return \Illuminate\Http\Response
     */
    public function approvals()
    {
        $user = Auth::user();
        $department = $user->department;
        
        if (!$department) {
            return redirect()->route('admin.department.index')->with('error', 'You are not assigned to any department.');
        }
        
        $pendingUsers = User::where('department_id', $department->id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.department.approvals', [
            'department' => $department,
            'pendingUsers' => $pendingUsers,
        ]);
    }
    
    /**
     * Approve a user
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function approveUser(User $user)
    {
        $admin = Auth::user();
        $department = $admin->department;
        
        // Check if user belongs to department
        if ($user->department_id !== $department->id) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to approve this user.'
            ], 403);
        }
        
        // Check if user is pending
        if ($user->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'User is not pending approval.'
            ], 400);
        }
        
        try {
            // Update user status
            $user->update(['status' => 'approved']);
            
            // Send approval email to the user
            try {
                \Log::info('Department admin approving user', [
                    'user_id' => $user->id,
                    'admin_id' => $admin->id,
                    'department_id' => $department->id
                ]);
                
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
                \Illuminate\Support\Facades\Mail::send('emails.alumni-registration-status', [
                    'user' => $userData,
                    'status' => 'approved',
                    'additionalMessage' => null
                ], function($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Your Alumni Registration Has Been Approved');
                });
                
                // Create a notification for the user
                try {
                    \App\Models\Notification::create([
                        'user_id' => $user->id,
                        'type' => 'account_approved',
                        'title' => 'Account Approved',
                        'message' => 'Your account has been approved. You can now log in to the Alumni Portal.',
                        'data' => [
                            'approved_by' => $admin->id,
                            'approved_at' => now()->format('Y-m-d H:i:s'),
                        ],
                        'action_url' => url('/login'),
                        'icon' => 'fas fa-check-circle',
                        'priority' => 'high'
                    ]);
                } catch (\Exception $e) {
                    \Log::error('Failed to create notification for user approval', [
                        'user_id' => $user->id,
                        'error' => $e->getMessage(),
                        'admin_id' => $admin->id
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error('Failed to send approval email to user', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                    'admin_id' => $admin->id
                ]);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'User approved successfully.'
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to approve user', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'admin_id' => $admin->id
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve user: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Reject a user
     *
     * @param \App\Models\User $user
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function rejectUser(User $user, Request $request)
    {
        $admin = Auth::user();
        $department = $admin->department;
        
        // Check if user belongs to department
        if ($user->department_id !== $department->id) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to reject this user.'
            ], 403);
        }
        
        // Check if user is pending
        if ($user->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'User is not pending approval.'
            ], 400);
        }
        
        try {
            // Update user status
            $user->update(['status' => 'rejected']);
            
            // Send rejection email to the user
            try {
                $additionalMessage = $request->input('reason');
                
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
                
                // Use direct mail sending
                \Illuminate\Support\Facades\Mail::send('emails.alumni-registration-status', [
                    'user' => $userData,
                    'status' => 'rejected',
                    'additionalMessage' => $additionalMessage
                ], function($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Your Alumni Registration Status Update');
                });
            } catch (\Exception $e) {
                \Log::error('Failed to send rejection email to user', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                    'admin_id' => $admin->id
                ]);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'User rejected successfully.'
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to reject user', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'admin_id' => $admin->id
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject user: ' . $e->getMessage()
            ], 500);
        }
    }
}
