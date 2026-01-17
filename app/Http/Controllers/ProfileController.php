<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display the user's profile
     */
    public function show()
    {
        try {
            $user = auth()->user();
            
            // Load relationships safely
            $user->load(['department', 'institution']);
            
            // Try to load rsvps relationship if it exists
            try {
                $user->load(['rsvps.event']);
            } catch (\Exception $e) {
                \Log::warning('Could not load rsvps relationship', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage()
                ]);
            }
            
            // Get user statistics based on role
            $stats = $this->getUserStats($user);
            $isOwnProfile = true;
            $canEdit = true;
            
            return view('profile.show', compact('user', 'stats', 'isOwnProfile', 'canEdit'));
        } catch (\Exception $e) {
            \Log::error('Error displaying profile', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('dashboard')
                ->with('error', 'Unable to load profile. Please try again.');
        }
    }

    /**
     * View another user's profile
     */
    public function viewUser(User $user)
    {
        try {
            $currentUser = auth()->user();
            
            // Check if viewing own profile - redirect to show
            if ($currentUser->id === $user->id) {
                return redirect()->route('profile.show');
            }
            
            // Load relationships safely
            $user->load(['department', 'institution']);
            
            // Try to load posts relationship if it exists
            try {
                $user->load(['posts' => function($query) {
                    $query->where('status', 'approved')->latest()->take(5);
                }]);
            } catch (\Exception $e) {
                \Log::warning('Could not load posts relationship', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage()
                ]);
            }
            
            // Determine if current user can edit this profile
            $canEdit = $currentUser->isSuperAdmin();
            $isOwnProfile = false;
            
            // Get basic stats for the viewed user
            $stats = [
                'profile_completion' => $this->calculateProfileCompletion($user),
                'member_since' => $user->created_at ? $user->created_at->format('F Y') : 'Unknown',
                'posts_count' => $user->posts ? $user->posts->count() : 0,
            ];
            
            return view('profile.view', compact('user', 'stats', 'isOwnProfile', 'canEdit'));
        } catch (\Exception $e) {
            \Log::error('Error viewing user profile', [
                'viewer_id' => auth()->id(),
                'viewed_user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('directory.index')
                ->with('error', 'Unable to load user profile. Please try again.');
        }
    }

    /**
     * Edit another user's profile (Super Admin only)
     */
    public function editUser(User $user)
    {
        $currentUser = auth()->user();
        
        // Only Super Admin can edit other users
        if (!$currentUser->isSuperAdmin()) {
            abort(403, 'Only Super Admin can edit other users\' profiles.');
        }
        
        $departments = Department::where('institution_id', $user->institution_id)->get();
        
        return view('profile.edit-user', compact('user', 'departments'));
    }

    /**
     * Update another user's profile (Super Admin only)
     */
    public function updateUser(Request $request, User $user)
    {
        $currentUser = auth()->user();
        
        // Only Super Admin can update other users
        if (!$currentUser->isSuperAdmin()) {
            abort(403, 'Only Super Admin can update other users\' profiles.');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'usn' => ['nullable', 'string', 'max:20', Rule::unique('users')->ignore($user->id)],
            'graduation_year' => 'nullable|integer|min:1950|max:' . (date('Y') + 10),
            'current_company' => 'nullable|string|max:255',
            'current_position' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'linkedin_url' => 'nullable|url|max:255',
            'bio' => 'nullable|string|max:1000',
            'department_id' => 'nullable|exists:departments,id',
            'status' => 'nullable|in:pending,approved,rejected,suspended',
            'role' => 'nullable|in:alumnus,department_admin,chapter_admin,super_admin',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $fieldsToUpdate = [
                'name', 'email', 'phone', 'usn', 'graduation_year',
                'current_company', 'current_position', 'location', 'city',
                'linkedin_url', 'bio', 'department_id', 'status', 'role'
            ];
            
            $user->update($request->only($fieldsToUpdate));

            \Log::info('User profile updated by Super Admin', [
                'admin_id' => $currentUser->id,
                'user_id' => $user->id,
                'updated_fields' => array_keys($request->only($fieldsToUpdate))
            ]);

            return redirect()->route('profile.view', $user)
                ->with('success', 'User profile updated successfully');

        } catch (\Exception $e) {
            \Log::error('Failed to update user profile', [
                'admin_id' => $currentUser->id,
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()
                ->with('error', 'Failed to update profile. Please try again.')
                ->withInput();
        }
    }

    /**
     * Show the form for editing the user's profile
     */
    public function edit()
    {
        $user = auth()->user();
        $departments = Department::where('institution_id', app('current_institution'))->get();
        
        return view('profile.edit', compact('user', 'departments'));
    }

    /**
     * Update the user's profile
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        // If this is an AJAX call that only updates the profile picture,
        // validate and process it separately to avoid requiring other fields
        if (($request->expectsJson() || $request->ajax()) && $request->hasFile('profile_picture') &&
            empty($request->except(['profile_picture', '_token', '_method']))) {
            $validator = Validator::make($request->all(), [
                'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            try {
                // Delete old profile picture if exists
                if ($user->profile_picture) {
                    Storage::disk('public')->delete($user->profile_picture);
                }

                $profilePicturePath = $request->file('profile_picture')->store('profile-pictures', 'public');
                $user->profile_picture = $profilePicturePath;
                $user->save();

                \Log::info('Profile picture updated successfully', [
                    'user_id' => $user->id,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Profile picture updated successfully',
                    'user' => $user
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to update profile picture', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update profile picture. Please try again.'
                ], 500);
            }
        }

        // Full profile update validation
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'usn' => ['nullable', 'string', 'max:20', Rule::unique('users')->ignore($user->id)],
            'graduation_year' => 'nullable|integer|min:1950|max:' . (date('Y') + 10),
            'current_company' => 'nullable|string|max:255',
            'current_position' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'linkedin_url' => 'nullable|url|max:255',
            'bio' => 'nullable|string|max:1000',
            'department_id' => 'nullable|exists:departments,id',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Handle profile picture upload
            if ($request->hasFile('profile_picture')) {
                // Delete old profile picture if exists
                if ($user->profile_picture) {
                    Storage::disk('public')->delete($user->profile_picture);
                }
                
                $profilePicturePath = $request->file('profile_picture')->store('profile-pictures', 'public');
                $user->profile_picture = $profilePicturePath;
            }

            // Prepare fields to update
            $fieldsToUpdate = [
                'name', 'email', 'phone', 'usn', 'graduation_year',
                'current_company', 'current_position', 'location', 'city',
                'linkedin_url', 'bio'
            ];
            
            // Department admins cannot change their department
            if ($user->role !== 'department_admin') {
                $fieldsToUpdate[] = 'department_id';
            }
            
            // Update user data
            $user->update($request->only($fieldsToUpdate));

            // If profile picture was uploaded, save it
            if (isset($profilePicturePath)) {
                $user->profile_picture = $profilePicturePath;
                $user->save();
            }

            // Log the update activity
            \Log::info('Profile updated successfully', [
                'user_id' => $user->id,
                'updated_fields' => array_keys($request->only($fieldsToUpdate)),
                'role' => $user->role,
                'department_change_blocked' => $user->role === 'department_admin'
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Profile updated successfully',
                    'user' => $user->load('department', 'institution')
                ]);
            }

            return redirect()->route('profile.show')
                ->with('success', 'Profile updated successfully');

        } catch (\Exception $e) {
            \Log::error('Failed to update profile', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update profile. Please try again.'
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Failed to update profile. Please try again.')
                ->withInput();
        }
    }

    /**
     * Update the user's password
     */
    public function updatePassword(Request $request)
    {
        $user = auth()->user();
        
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($validator, 'password_update')
                ->withInput();
        }

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => ['current_password' => ['The current password is incorrect.']]
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors(['current_password' => 'The current password is incorrect.'], 'password_update');
        }

        try {
            $user->update([
                'password' => Hash::make($request->password)
            ]);

            \Log::info('Password updated successfully', [
                'user_id' => $user->id
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Password updated successfully'
                ]);
            }

            return redirect()->route('profile.show')
                ->with('success', 'Password updated successfully');

        } catch (\Exception $e) {
            \Log::error('Failed to update password', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update password. Please try again.'
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Failed to update password. Please try again.');
        }
    }

    /**
     * Get user statistics based on role
     */
    private function getUserStats($user)
    {
        $stats = [];
        
        try {
            if ($user->isSuperAdmin()) {
                $stats = [
                    'total_institutions' => \App\Models\Institution::count() ?? 0,
                    'total_users' => User::count() ?? 0,
                    'total_events' => class_exists('\App\Models\Event') ? \App\Models\Event::count() : 0,
                    'pending_approvals' => User::where('status', 'pending')->count() ?? 0,
                ];
            } elseif ($user->isDepartmentAdmin()) {
                $stats = [
                    'department_users' => User::where('department_id', $user->department_id)->count() ?? 0,
                    'pending_approvals' => User::where('department_id', $user->department_id)
                        ->where('status', 'pending')->count() ?? 0,
                    'events_organized' => class_exists('\App\Models\Event') ? \App\Models\Event::where('created_by', $user->id)->count() : 0,
                    'total_rsvps' => $user->rsvps ? $user->rsvps->count() : 0,
                ];
            } else {
                // Alumni stats
                $stats = [
                    'events_attended' => $user->rsvps ? $user->rsvps->where('status', 'attended')->count() : 0,
                    'events_registered' => $user->rsvps ? $user->rsvps->count() : 0,
                    'profile_completion' => $this->calculateProfileCompletion($user),
                    'member_since' => $user->created_at ? $user->created_at->format('F Y') : 'Unknown',
                ];
            }
        } catch (\Exception $e) {
            \Log::error('Error getting user stats', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            
            // Return default stats on error
            $stats = [
                'total_institutions' => 0,
                'total_users' => 0,
                'total_events' => 0,
                'pending_approvals' => 0,
                'department_users' => 0,
                'events_organized' => 0,
                'total_rsvps' => 0,
                'events_attended' => 0,
                'events_registered' => 0,
                'profile_completion' => 0,
                'member_since' => 'Unknown',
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
            'name', 'email', 'phone', 'usn', 'graduation_year',
            'current_company', 'current_position', 'location', 
            'linkedin_url', 'bio', 'profile_picture'
        ];
        
        $completedFields = 0;
        foreach ($fields as $field) {
            if (!empty($user->$field)) {
                $completedFields++;
            }
        }
        
        return round(($completedFields / count($fields)) * 100);
    }
}
