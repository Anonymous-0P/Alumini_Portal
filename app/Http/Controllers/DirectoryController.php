<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Department;
use App\Models\Connection;
use Illuminate\Support\Facades\Auth;

class DirectoryController extends Controller
{
    public function index(Request $request)
    {
        // Base query for approved alumni from current institution
        $query = User::with(['department'])
            ->where('institution_id', app('current_institution'))
            ->where('status', 'approved')
            ->where('role', 'alumnus');

        $user = Auth::user();
        
        // Department admins can only see alumni from their department
        if ($user && $user->role === 'department_admin') {
            $query->where('department_id', $user->department_id);
        }

        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('current_company', 'like', '%' . $searchTerm . '%')
                  ->orWhere('current_position', 'like', '%' . $searchTerm . '%')
                  ->orWhere('usn', 'like', '%' . $searchTerm . '%');
            });
        }

        // Filter by graduation year
        if ($request->filled('graduation_year')) {
            $query->where('graduation_year', $request->graduation_year);
        }

        // Filter by department (only for super admins and regular users)
        if ($request->filled('department_id') && (!$user || $user->role !== 'department_admin')) {
            $query->where('department_id', $request->department_id);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Filter by company/industry (using current_company field)
        if ($request->filled('company')) {
            $query->where('current_company', 'like', '%' . $request->company . '%');
        }

        // Sorting
        $sortBy = $request->get('sort', 'name');
        $sortOrder = $request->get('order', 'asc');
        
        switch ($sortBy) {
            case 'graduation_year':
                $query->orderBy('graduation_year', $sortOrder);
                break;
            case 'created_at':
                $query->orderBy('created_at', $sortOrder);
                break;
            case 'location':
                $query->orderBy('location', $sortOrder);
                break;
            default:
                $query->orderBy('name', $sortOrder);
                break;
        }

        // Get paginated results
        $users = $query->paginate(12)->withQueryString();

        // Get departments for filter dropdown
        $departments = Department::where('institution_id', app('current_institution'))
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // Get unique graduation years for filter
        $graduationYears = User::where('institution_id', app('current_institution'))
            ->where('status', 'approved')
            ->where('role', 'alumnus')
            ->whereNotNull('graduation_year')
            ->distinct()
            ->orderBy('graduation_year', 'desc')
            ->pluck('graduation_year');

        // Get unique locations for filter
        $locations = User::where('institution_id', app('current_institution'))
            ->where('status', 'approved')
            ->where('role', 'alumnus')
            ->whereNotNull('location')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');

        // Get current user's connections and connection requests
        $currentUser = Auth::user();
        $connectionIds = [];
        $pendingRequestIds = [];
        $receivedRequestIds = [];
        
        if ($currentUser) {
            // Get IDs of users the current user is connected with
            $sentAccepted = $currentUser->sentConnections()
                ->where('status', 'accepted')
                ->pluck('receiver_id')
                ->toArray();
            
            $receivedAccepted = $currentUser->receivedConnections()
                ->where('status', 'accepted')
                ->pluck('requester_id')
                ->toArray();
            
            $connectionIds = array_merge($sentAccepted, $receivedAccepted);
            
            // Get IDs of users the current user has sent pending requests to
            $pendingRequestIds = $currentUser->sentConnections()
                ->where('status', 'pending')
                ->pluck('receiver_id')
                ->toArray();
            
            // Get IDs of users who have sent pending requests to the current user
            $receivedRequestIds = $currentUser->receivedConnections()
                ->where('status', 'pending')
                ->pluck('requester_id')
                ->toArray();
        }
        
        return view('directory.index', compact(
            'users', 
            'departments', 
            'graduationYears', 
            'locations', 
            'request',
            'connectionIds',
            'pendingRequestIds',
            'receivedRequestIds'
        ));
    }

    /**
     * AJAX search endpoint for real-time search
     */
    public function search(Request $request)
    {
        $query = User::with(['department'])
            ->where('institution_id', app('current_institution'))
            ->where('status', 'approved')
            ->where('role', 'alumnus');

        if ($request->filled('q')) {
            $searchTerm = $request->q;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('current_company', 'like', '%' . $searchTerm . '%')
                  ->orWhere('current_position', 'like', '%' . $searchTerm . '%');
            });
        }

        $users = $query->limit(10)->get();

        return response()->json([
            'users' => $users->map(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'graduation_year' => $user->graduation_year,
                    'department' => $user->department->name ?? 'N/A',
                    'current_company' => $user->current_company,
                    'current_position' => $user->current_position,
                    'location' => $user->location,
                    'profile_picture' => $user->profile_picture ? asset('storage/' . $user->profile_picture) : null,
                    'initials' => strtoupper(substr($user->name, 0, 2))
                ];
            })
        ]);
    }
}
