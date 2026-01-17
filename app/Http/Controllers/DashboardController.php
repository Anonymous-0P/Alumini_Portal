<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Event;
use App\Models\Job;
use App\Models\News;
use App\Models\Post;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        // Redirect unapproved users
        if (!$user->isApproved()) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Your account is not approved. Please contact administrator.');
        }

        $data = [
            'user' => $user,
            'stats' => $this->getDashboardStats($user),
            'recentEvents' => $this->getRecentEvents(),
            'recentJobs' => $this->getRecentJobs(),
            'recentNews' => $this->getRecentNews(),
            'pendingApprovals' => $this->getPendingApprovals($user),
            'myPosts' => $this->getMyPosts($user),
            'recentApprovedPosts' => $this->getRecentApprovedPosts(),
            'pendingPosts' => $this->getPendingPosts($user),
        ];

        return view('dashboard', $data);
    }

    /**
     * Get dashboard statistics based on user role
     */
    private function getDashboardStats($user)
    {
        $stats = [];

        if ($user->isAdmin()) {
            // Base query for institution
            $institutionId = app('current_institution');
            
            // Chapter admin - filter by assigned city
            if ($user->isChapterAdmin()) {
                $assignedCity = $user->assigned_city;
                
                $stats = [
                    'total_users' => User::where('institution_id', $institutionId)
                        ->where('city', $assignedCity)->count(),
                    'pending_approvals' => User::where('institution_id', $institutionId)
                        ->where('city', $assignedCity)
                        ->where('status', 'pending')->count(),
                    'active_events' => Event::where('institution_id', $institutionId)
                        ->where('city', $assignedCity)
                        ->where('start_at', '>=', now())->count(),
                    'total_alumni' => User::where('institution_id', $institutionId)
                        ->where('city', $assignedCity)
                        ->where('role', 'alumnus')
                        ->where('status', 'approved')->count(),
                    'assigned_city' => $assignedCity,
                ];
            } else {
                // Super admin and department admin - see all
                $stats = [
                    'total_users' => User::where('institution_id', $institutionId)->count(),
                    'pending_approvals' => User::where('institution_id', $institutionId)
                        ->where('status', 'pending')->count(),
                    'active_events' => Event::where('institution_id', $institutionId)
                        ->where('start_at', '>=', now())->count(),
                    'total_alumni' => User::where('institution_id', $institutionId)
                        ->where('role', 'alumnus')
                        ->where('status', 'approved')->count(),
                ];
            }
        } else {
            // Count alumni network (all approved alumni users in the institution)
            $alumniNetworkCount = User::where('institution_id', app('current_institution'))
                ->where('role', 'alumnus')
                ->where('status', 'approved')
                ->count();
                
            // Count latest news
            $latestNewsCount = News::where('institution_id', app('current_institution'))
                ->count();
                
            $stats = [
                'profile_completion' => $this->calculateProfileCompletion($user),
                'events_attended' => $user->rsvps()->where('status', 'attended')->count(),
                'upcoming_events' => Event::where('institution_id', app('current_institution'))
                    ->where('start_at', '>=', now())->count(),
                'job_opportunities' => Job::where('institution_id', app('current_institution'))
                    ->where('is_active', true)
                    ->where('status', 'approved')
                    ->where(function($query) {
                        $query->whereNull('application_deadline')
                            ->orWhere('application_deadline', '>=', now());
                    })->count(),
                'alumni_network' => $alumniNetworkCount,
                'latest_news' => $latestNewsCount,
            ];
        }

        return $stats;
    }

    /**
     * Calculate profile completion percentage
     */
    private function calculateProfileCompletion($user)
    {
        $fields = [
            'name', 'email', 'phone', 'current_company', 
            'current_position', 'location', 'linkedin_url'
        ];
        
        $completed = 0;
        foreach ($fields as $field) {
            if (!empty($user->$field)) {
                $completed++;
            }
        }
        
        return round(($completed / count($fields)) * 100);
    }

    /**
     * Get recent events
     */
    private function getRecentEvents()
    {
        $user = Auth::user();
        $query = Event::where('institution_id', app('current_institution'))
            ->where('start_at', '>=', now());
        
        // Chapter admin - filter by assigned city
        if ($user->isChapterAdmin() && $user->assigned_city) {
            $query->where('city', $user->assigned_city);
        }
        
        return $query->orderBy('start_at', 'asc')
            ->with(['rsvps' => function($query) {
                $query->where('user_id', Auth::id());
            }])
            ->limit(3)
            ->get();
    }
    
    /**
     * Get recent jobs (only approved jobs for all users)
     */
    private function getRecentJobs()
    {
        return Job::where('institution_id', app('current_institution'))
            ->where('is_active', true)
            ->where('status', 'approved')
            ->where(function($query) {
                $query->whereNull('application_deadline')
                    ->orWhere('application_deadline', '>=', now());
            })
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
    }
    
    /**
     * Get recent news
     */
    private function getRecentNews()
    {
        return News::where('institution_id', app('current_institution'))
            ->orderBy('published_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(3) // Changed from 5 to 3
            ->get();
    }

    /**
     * Get pending approvals for admins
     */
    private function getPendingApprovals($user)
    {
        if (!$user->isAdmin()) {
            return collect();
        }

        $query = User::where('institution_id', app('current_institution'))
            ->where('status', 'pending');

        // Chapter admin - only see users from their assigned city
        if ($user->isChapterAdmin() && $user->assigned_city) {
            $query->where('city', $user->assigned_city);
        }
        
        // Department admins only see their department
        if ($user->isDepartmentAdmin()) {
            $query->where('department_id', $user->department_id);
        }

        return $query->latest()->limit(3)->get();
    }

    /**
     * Get posts created by the current user
     */
    private function getMyPosts($user)
    {
        try {
            $institutionId = app('current_institution') ?? $user->institution_id;
            
            return Post::where('user_id', $user->id)
                ->where('institution_id', $institutionId)
                ->with('user')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            return collect();
        }
    }

    /**
     * Get recently approved posts from all alumni
     */
    private function getRecentApprovedPosts()
    {
        try {
            $institutionId = app('current_institution');
            
            if (!$institutionId) {
                return collect();
            }
            
            return Post::where('institution_id', $institutionId)
                ->where('status', 'approved')
                ->with('user')
                ->orderByDesc('approved_at')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            return collect();
        }
    }

    /**
     * Get pending posts created by the current user
     */
    private function getPendingPosts($user)
    {
        try {
            $institutionId = app('current_institution') ?? $user->institution_id;
            
            return Post::where('user_id', $user->id)
                ->where('institution_id', $institutionId)
                ->where('status', 'pending')
                ->with('user')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            return collect();
        }
    }
}
