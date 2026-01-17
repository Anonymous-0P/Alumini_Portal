<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Department;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JobController extends Controller
{
    /**
     * Display a listing of jobs
     */
    public function index(Request $request)
    {
        $query = Job::with(['institution', 'poster', 'department']);
        
        // Filter by institution if user is not super admin
        if (!Auth::user()->isSuperAdmin()) {
            $query->where('institution_id', Auth::user()->institution_id);
        }

        // Only show approved jobs to non-admins (alumni can see their own pending jobs)
        $user = Auth::user();
        if ($user->role === 'alumnus') {
            $query->where(function($q) use ($user) {
                $q->where('status', 'approved')
                  ->orWhere('posted_by', $user->id);
            });
        } elseif (!$user->isSuperAdmin()) {
            $query->where('status', 'approved');
        }

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }

        if ($request->filled('experience_level')) {
            $query->where('experience_level', $request->experience_level);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        if ($request->filled('department')) {
            $query->where('department_preference', $request->department);
        }

        // Default sorting
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        
        if ($sortBy === 'featured') {
            $query->orderBy('is_featured', 'desc')->orderBy('created_at', 'desc');
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $jobs = $query->paginate(12);
        
        // Get departments based on user's institution
        if (Auth::user()->isSuperAdmin()) {
            $departments = Department::all();
        } else {
            $departments = Department::where('institution_id', Auth::user()->institution_id)->get();
        }

        // For AJAX requests, return JSON
        if ($request->expectsJson()) {
            return response()->json([
                'jobs' => $jobs,
                'html' => view('jobs.partials.job-list', compact('jobs'))->render(),
                'pagination' => $jobs->links()->render()
            ]);
        }

        return view('jobs.index', compact('jobs', 'departments'));
    }

    /**
     * Show the form for creating a new job
     */
    public function create()
    {
        // Only alumni and super_admin can create jobs
        $user = Auth::user();
        if (!in_array($user->role, ['alumnus', 'super_admin'])) {
            abort(403, 'Only alumni can post job opportunities.');
        }
        
        // Get departments based on user's institution
        if ($user->isSuperAdmin()) {
            $departments = Department::all();
        } else {
            $departments = Department::where('institution_id', $user->institution_id)->get();
        }
        
        return view('jobs.create', compact('departments'));
    }

    /**
     * Store a newly created job
     */
    public function store(Request $request)
    {
        // Only alumni and super_admin can create jobs
        $user = Auth::user();
        if (!in_array($user->role, ['alumnus', 'super_admin'])) {
            abort(403, 'Only alumni can post job opportunities.');
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'job_type' => 'required|in:full-time,part-time,contract,internship,remote',
            'experience_level' => 'required|in:entry,mid,senior,lead',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'currency' => 'nullable|string|max:10',
            'application_url' => 'nullable|url',
            'application_email' => 'nullable|email',
            'application_deadline' => 'nullable|date|after:today',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:20',
            'department_preference' => 'nullable|exists:departments,id',
            'skills_required' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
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
            $jobData = $request->only([
                'title', 'company', 'location', 'job_type', 'experience_level',
                'description', 'requirements', 'benefits', 'salary_min', 'salary_max',
                'currency', 'application_url', 'application_email', 'application_deadline',
                'contact_person', 'contact_email', 'contact_phone', 'department_preference'
            ]);

            // Process skills
            if ($request->filled('skills_required')) {
                $skills = array_map('trim', explode(',', $request->skills_required));
                $jobData['skills_required'] = array_filter($skills);
            }

            // Set institution ID based on user
            $user = Auth::user();
            if ($user->isSuperAdmin()) {
                // For super admin, use their institution or default to first available
                $jobData['institution_id'] = $user->institution_id ?? \App\Models\Institution::first()->id;
            } else {
                // For other users, use their institution
                if (!$user->institution_id) {
                    throw new \Exception('User must be associated with an institution to post jobs.');
                }
                $jobData['institution_id'] = $user->institution_id;
            }
            $jobData['posted_by'] = Auth::id();
            $jobData['is_featured'] = $request->boolean('is_featured');
            $jobData['is_active'] = $request->boolean('is_active', true);
            $jobData['currency'] = $request->get('currency', 'INR');
            
            // Set status based on user role
            // Super admin jobs are auto-approved, alumni jobs need approval
            if (Auth::user()->isSuperAdmin()) {
                $jobData['status'] = 'approved';
                $jobData['approved_by'] = Auth::id();
                $jobData['approved_at'] = now();
            } else {
                $jobData['status'] = 'pending';
            }

            $job = Job::create($jobData);
            
            // Notify super admins if job needs approval
            if ($job->status === 'pending') {
                $this->notifySuperAdminsAboutPendingJob($job);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $job->status === 'pending' 
                        ? 'Job submitted for approval. You will be notified once it is reviewed.' 
                        : 'Job posted successfully',
                    'job' => $job->load(['institution', 'poster', 'department'])
                ]);
            }

            $message = $job->status === 'pending' 
                ? 'Job submitted for approval. You will be notified once it is reviewed.' 
                : 'Job posted successfully';
                
            return redirect()->route('jobs.show', $job)
                ->with('success', $message);

        } catch (\Exception $e) {
            \Log::error('Failed to create job', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
                'job_data' => $jobData ?? null
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create job: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Failed to create job: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified job
     */
    public function show(Job $job)
    {
        $this->authorize('view', $job);
        
        $job->load(['institution', 'poster', 'department']);
        
        // Get related jobs (only approved jobs)
        $relatedJobs = Job::where('institution_id', $job->institution_id)
            ->where('id', '!=', $job->id)
            ->where('is_active', true)
            ->where('status', 'approved')
            ->where(function($query) use ($job) {
                $query->where('job_type', $job->job_type)
                      ->orWhere('experience_level', $job->experience_level)
                      ->orWhere('company', $job->company);
            })
            ->limit(3)
            ->get();

        return view('jobs.show', compact('job', 'relatedJobs'));
    }

    /**
     * Show the form for editing the specified job
     */
    public function edit(Job $job)
    {
        $this->authorize('update', $job);
        
        $departments = Department::where('institution_id', app('current_institution'))->get();
        
        return view('jobs.edit', compact('job', 'departments'));
    }

    /**
     * Update the specified job
     */
    public function update(Request $request, Job $job)
    {
        $this->authorize('update', $job);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'job_type' => 'required|in:full-time,part-time,contract,internship,remote',
            'experience_level' => 'required|in:entry,mid,senior,lead',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'currency' => 'nullable|string|max:10',
            'application_url' => 'nullable|url',
            'application_email' => 'nullable|email',
            'application_deadline' => 'nullable|date',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:20',
            'department_preference' => 'nullable|exists:departments,id',
            'skills_required' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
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
            $jobData = $request->only([
                'title', 'company', 'location', 'job_type', 'experience_level',
                'description', 'requirements', 'benefits', 'salary_min', 'salary_max',
                'currency', 'application_url', 'application_email', 'application_deadline',
                'contact_person', 'contact_email', 'contact_phone', 'department_preference'
            ]);

            // Process skills
            if ($request->filled('skills_required')) {
                $skills = array_map('trim', explode(',', $request->skills_required));
                $jobData['skills_required'] = array_filter($skills);
            } else {
                $jobData['skills_required'] = null;
            }

            $jobData['is_featured'] = $request->boolean('is_featured');
            $jobData['is_active'] = $request->boolean('is_active', true);

            $job->update($jobData);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Job updated successfully',
                    'job' => $job->load(['institution', 'poster', 'department'])
                ]);
            }

            return redirect()->route('jobs.show', $job)
                ->with('success', 'Job updated successfully');

        } catch (\Exception $e) {
            \Log::error('Failed to update job', [
                'job_id' => $job->id,
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update job. Please try again.'
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Failed to update job. Please try again.')
                ->withInput();
        }
    }

    /**
     * Toggle job status (active/inactive)
     */
    public function toggleStatus(Job $job)
    {
        $this->authorize('update', $job);

        try {
            $job->update(['is_active' => !$job->is_active]);
            
            $status = $job->is_active ? 'activated' : 'deactivated';
            $message = "Job {$status} successfully";

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'is_active' => $job->is_active
                ]);
            }

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            \Log::error('Failed to toggle job status', [
                'job_id' => $job->id,
                'error' => $e->getMessage()
            ]);

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update job status'
                ], 500);
            }

            return back()->with('error', 'Failed to update job status');
        }
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Job $job)
    {
        $this->authorize('update', $job);

        try {
            $job->update(['is_featured' => !$job->is_featured]);
            
            $status = $job->is_featured ? 'featured' : 'unfeatured';
            $message = "Job marked as {$status} successfully";

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'is_featured' => $job->is_featured
                ]);
            }

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            \Log::error('Failed to toggle job featured status', [
                'job_id' => $job->id,
                'error' => $e->getMessage()
            ]);

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update featured status'
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to update featured status');
        }
    }

    /**
     * Remove the specified job from storage
     */
    public function destroy(Job $job)
    {
        $this->authorize('delete', $job);

        try {
            $jobTitle = $job->title;
            $job->delete();

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Job '{$jobTitle}' deleted successfully"
                ]);
            }

            return redirect()->route('jobs.index')
                ->with('success', "Job '{$jobTitle}' deleted successfully");

        } catch (\Exception $e) {
            \Log::error('Failed to delete job', [
                'job_id' => $job->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete job. Please try again.'
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Failed to delete job. Please try again.');
        }
    }

    /**
     * Apply for a job (Alumni only)
     */
    public function apply(Request $request, Job $job)
    {
        // Check if user is alumni
        if (!Auth::user()->isAlumnus()) {
            return response()->json([
                'success' => false,
                'message' => 'Only alumni can apply for jobs.'
            ], 403);
        }

        // Check if job is still active and not expired
        if (!$job->is_active || $job->is_expired) {
            return response()->json([
                'success' => false,
                'message' => 'This job is no longer accepting applications.'
            ], 400);
        }

        // Check if user has already applied
        $existingApplication = JobApplication::where('job_id', $job->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingApplication) {
            return response()->json([
                'success' => false,
                'message' => 'You have already applied for this job.'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'cover_letter' => 'required|string|max:5000',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120', // 5MB max
            'additional_info' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $applicationData = [
                'job_id' => $job->id,
                'user_id' => Auth::id(),
                'cover_letter' => $request->cover_letter,
                'additional_info' => $request->additional_info,
                'applied_at' => now()
            ];

            // Handle resume upload
            if ($request->hasFile('resume')) {
                $resumePath = $request->file('resume')->store('resumes', 'public');
                $applicationData['resume_path'] = $resumePath;
            }

            $application = JobApplication::create($applicationData);

            // Create notification for super admins about new job application
            Notification::createJobApplication(
                $job->id,
                Auth::id(),
                $job->title,
                Auth::user()->name
            );
            
            // Trigger browser notification for super admins
            $this->triggerBrowserNotification([
                'type' => 'job_application',
                'title' => 'New Job Application',
                'message' => Auth::user()->name . " applied for job: {$job->title}",
                'action_url' => route('jobs.applicants', $job->id)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Application submitted successfully!',
                'application' => $application->load(['job', 'user'])
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to submit job application', [
                'job_id' => $job->id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to submit application. Please try again.'
            ], 500);
        }
    }

    /**
     * View applicants for a job (Super Admin only)
     */
    public function applicants(Job $job)
    {
        // Only super admins can view applicants
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Only super admins can view job applicants.');
        }

        $applications = JobApplication::with(['user', 'reviewer'])
            ->where('job_id', $job->id)
            ->orderBy('applied_at', 'desc')
            ->paginate(20);

        return view('jobs.applicants', compact('job', 'applications'));
    }

    /**
     * Update application status (Super Admin only)
     */
    public function updateApplicationStatus(Request $request, JobApplication $application)
    {
        // Only super admins can update application status
        if (!Auth::user()->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only super admins can update application status.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,reviewed,shortlisted,rejected,hired',
            'reviewer_notes' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $application->update([
                'status' => $request->status,
                'reviewed_at' => now(),
                'reviewed_by' => Auth::id(),
                'reviewer_notes' => $request->reviewer_notes
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Application status updated successfully',
                'application' => $application->load(['user', 'reviewer'])
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to update application status', [
                'application_id' => $application->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update application status'
            ], 500);
        }
    }

    /**
     * Withdraw job application (Alumni only)
     */
    public function withdrawApplication(JobApplication $application)
    {
        // Check if user owns the application
        if ($application->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only withdraw your own applications.'
            ], 403);
        }

        // Check if application can be withdrawn
        if (!$application->canBeWithdrawn()) {
            return response()->json([
                'success' => false,
                'message' => 'This application cannot be withdrawn at this stage.'
            ], 400);
        }

        try {
            $application->delete();

            return response()->json([
                'success' => true,
                'message' => 'Application withdrawn successfully'
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to withdraw application', [
                'application_id' => $application->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to withdraw application'
            ], 500);
        }
    }

    /**
     * Trigger browser notification for super admins
     */
    private function triggerBrowserNotification($notificationData)
    {
        // Store notification data in session for JavaScript to pick up
        session()->flash('browser_notification', $notificationData);
    }

    /**
     * Display pending jobs for admin approval
     */
    public function pending()
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Only super admins can view pending jobs.');
        }

        $pendingJobs = Job::with(['poster', 'institution', 'department'])
            ->pending()
            ->where('institution_id', app('current_institution'))
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('jobs.pending', compact('pendingJobs'));
    }

    /**
     * Approve a job posting
     */
    public function approve(Job $job)
    {
        if (!Auth::user()->isSuperAdmin()) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            abort(403, 'Only super admins can approve jobs.');
        }

        if (!$job->isPending()) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Job is not pending approval.'], 400);
            }
            return back()->with('error', 'Job is not pending approval.');
        }

        try {
            $job->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now()
            ]);

            // Notify the job poster
            $this->notifyJobPosterApproved($job);

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Job approved successfully!'
                ]);
            }

            return back()->with('success', 'Job approved successfully!');

        } catch (\Exception $e) {
            \Log::error('Failed to approve job', ['job_id' => $job->id, 'error' => $e->getMessage()]);
            
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to approve job.'], 500);
            }
            return back()->with('error', 'Failed to approve job.');
        }
    }

    /**
     * Reject a job posting
     */
    public function reject(Request $request, Job $job)
    {
        if (!Auth::user()->isSuperAdmin()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            abort(403, 'Only super admins can reject jobs.');
        }

        if (!$job->isPending()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Job is not pending approval.'], 400);
            }
            return back()->with('error', 'Job is not pending approval.');
        }

        $request->validate([
            'reason' => 'required|string|min:10|max:500'
        ]);

        try {
            $job->update([
                'status' => 'rejected',
                'rejected_reason' => $request->reason,
                'rejected_at' => now()
            ]);

            // Notify the job poster
            $this->notifyJobPosterRejected($job);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Job rejected successfully!'
                ]);
            }

            return back()->with('success', 'Job rejected successfully!');

        } catch (\Exception $e) {
            \Log::error('Failed to reject job', ['job_id' => $job->id, 'error' => $e->getMessage()]);
            
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to reject job.'], 500);
            }
            return back()->with('error', 'Failed to reject job.');
        }
    }

    /**
     * Notify super admins about a pending job
     */
    private function notifySuperAdminsAboutPendingJob(Job $job)
    {
        $superAdmins = \App\Models\User::where('role', 'super_admin')
            ->where('institution_id', $job->institution_id)
            ->get();

        foreach ($superAdmins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'institution_id' => $job->institution_id,
                'type' => 'job_pending_approval',
                'title' => 'New Job Posting Pending Approval',
                'message' => "A new job posting '{$job->title}' at {$job->company} has been submitted by {$job->poster->first_name} {$job->poster->last_name} and is awaiting your approval.",
                'data' => json_encode(['job_id' => $job->id]),
                'action_url' => route('admin.jobs.pending'),
                'priority' => 'high'
            ]);
        }
    }

    /**
     * Notify job poster that their job was approved
     */
    private function notifyJobPosterApproved(Job $job)
    {
        if (!$job->poster) return;

        Notification::create([
            'user_id' => $job->posted_by,
            'institution_id' => $job->institution_id,
            'type' => 'job_approved',
            'title' => 'Your Job Posting Has Been Approved',
            'message' => "Great news! Your job posting '{$job->title}' at {$job->company} has been approved and is now visible to all alumni.",
            'data' => json_encode(['job_id' => $job->id]),
            'action_url' => route('jobs.show', $job),
            'priority' => 'medium'
        ]);
    }

    /**
     * Notify job poster that their job was rejected
     */
    private function notifyJobPosterRejected(Job $job)
    {
        if (!$job->poster) return;

        Notification::create([
            'user_id' => $job->posted_by,
            'institution_id' => $job->institution_id,
            'type' => 'job_rejected',
            'title' => 'Your Job Posting Was Not Approved',
            'message' => "Your job posting '{$job->title}' was not approved. Reason: {$job->rejected_reason}",
            'data' => json_encode(['job_id' => $job->id, 'reason' => $job->rejected_reason]),
            'action_url' => route('jobs.show', $job),
            'priority' => 'medium'
        ]);
    }
}
