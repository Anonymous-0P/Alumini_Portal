<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class PostManagementController extends Controller
{
    /**
     * Constructor - require super admin role
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isSuperAdmin()) {
                abort(403, 'Only Super Admins can access this page.');
            }
            return $next($request);
        });
    }

    /**
     * Display the post management dashboard
     */
    public function index(Request $request)
    {
        try {
            $institutionId = app('current_institution') ?? auth()->user()->institution_id;
            
            if (!$institutionId) {
                return view('admin.posts.management', [
                    'pendingPosts' => collect(),
                    'approvedPosts' => collect(),
                    'rejectedPosts' => collect(),
                    'stats' => $this->getPostStats(null),
                    'tab' => 'pending'
                ]);
            }

            $tab = $request->get('tab', 'pending');
            $searchQuery = $request->get('search', '');
            $filterUser = $request->get('user', '');
            $filterDate = $request->get('date', '');

            // Get posts based on tab
            $pendingPosts = $this->getPendingPosts($institutionId, $searchQuery, $filterUser, $filterDate);
            $approvedPosts = $this->getApprovedPosts($institutionId, $searchQuery, $filterUser, $filterDate);
            $rejectedPosts = $this->getRejectedPosts($institutionId, $searchQuery, $filterUser, $filterDate);

            // Get statistics
            $stats = $this->getPostStats($institutionId);

            // Get list of users for filter dropdown
            $users = User::where('institution_id', $institutionId)
                ->where('role', 'alumnus')
                ->where('status', 'approved')
                ->orderBy('name')
                ->get(['id', 'name']);

            return view('admin.posts.management', compact(
                'pendingPosts',
                'approvedPosts',
                'rejectedPosts',
                'stats',
                'tab',
                'searchQuery',
                'filterUser',
                'filterDate',
                'users'
            ));
        } catch (\Exception $e) {
            Log::error('Error loading post management dashboard', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return view('admin.posts.management', [
                'pendingPosts' => collect(),
                'approvedPosts' => collect(),
                'rejectedPosts' => collect(),
                'stats' => [],
                'tab' => 'pending',
                'users' => collect()
            ]);
        }
    }

    /**
     * Get pending posts
     */
    private function getPendingPosts($institutionId, $searchQuery = '', $filterUser = '', $filterDate = '')
    {
        $query = Post::where('institution_id', $institutionId)
            ->where('status', 'pending')
            ->with('user');

        if ($searchQuery) {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('title', 'like', "%{$searchQuery}%")
                  ->orWhere('content', 'like', "%{$searchQuery}%")
                  ->orWhereHas('user', function ($userQuery) use ($searchQuery) {
                      $userQuery->where('name', 'like', "%{$searchQuery}%");
                  });
            });
        }

        if ($filterUser) {
            $query->where('user_id', $filterUser);
        }

        if ($filterDate) {
            $query->whereDate('created_at', $filterDate);
        }

        return $query->orderByDesc('created_at')->paginate(10, ['*'], 'pending_page');
    }

    /**
     * Get approved posts
     */
    private function getApprovedPosts($institutionId, $searchQuery = '', $filterUser = '', $filterDate = '')
    {
        $query = Post::where('institution_id', $institutionId)
            ->where('status', 'approved')
            ->with('user', 'approvedBy');

        if ($searchQuery) {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('title', 'like', "%{$searchQuery}%")
                  ->orWhere('content', 'like', "%{$searchQuery}%")
                  ->orWhereHas('user', function ($userQuery) use ($searchQuery) {
                      $userQuery->where('name', 'like', "%{$searchQuery}%");
                  });
            });
        }

        if ($filterUser) {
            $query->where('user_id', $filterUser);
        }

        if ($filterDate) {
            $query->whereDate('approved_at', $filterDate);
        }

        return $query->orderByDesc('approved_at')->paginate(10, ['*'], 'approved_page');
    }

    /**
     * Get rejected posts
     */
    private function getRejectedPosts($institutionId, $searchQuery = '', $filterUser = '', $filterDate = '')
    {
        $query = Post::where('institution_id', $institutionId)
            ->where('status', 'rejected')
            ->with('user', 'approvedBy');

        if ($searchQuery) {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('title', 'like', "%{$searchQuery}%")
                  ->orWhere('content', 'like', "%{$searchQuery}%")
                  ->orWhereHas('user', function ($userQuery) use ($searchQuery) {
                      $userQuery->where('name', 'like', "%{$searchQuery}%");
                  });
            });
        }

        if ($filterUser) {
            $query->where('user_id', $filterUser);
        }

        if ($filterDate) {
            $query->whereDate('rejected_at', $filterDate);
        }

        return $query->orderByDesc('rejected_at')->paginate(10, ['*'], 'rejected_page');
    }

    /**
     * Get post statistics
     */
    private function getPostStats($institutionId)
    {
        if (!$institutionId) {
            return [
                'total_posts' => 0,
                'pending_posts' => 0,
                'approved_posts' => 0,
                'rejected_posts' => 0,
                'approval_rate' => 0
            ];
        }

        $totalPending = Post::where('institution_id', $institutionId)
            ->where('status', 'pending')->count();
        
        $totalApproved = Post::where('institution_id', $institutionId)
            ->where('status', 'approved')->count();
        
        $totalRejected = Post::where('institution_id', $institutionId)
            ->where('status', 'rejected')->count();
        
        $totalPosts = $totalPending + $totalApproved + $totalRejected;
        
        $approvalRate = $totalPosts > 0 ? round(($totalApproved / $totalPosts) * 100, 1) : 0;

        return [
            'total_posts' => $totalPosts,
            'pending_posts' => $totalPending,
            'approved_posts' => $totalApproved,
            'rejected_posts' => $totalRejected,
            'approval_rate' => $approvalRate
        ];
    }

    /**
     * Show post details modal
     */
    public function show(Post $post)
    {
        // Verify authorization
        if ($post->institution_id !== (app('current_institution') ?? auth()->user()->institution_id)) {
            abort(403, 'Unauthorized');
        }

        return response()->json([
            'post' => $post->load('user', 'approvedBy'),
            'html' => view('admin.posts.partials.post-detail-modal', compact('post'))->render()
        ]);
    }

    /**
     * Approve a post
     */
    public function approve(Request $request, Post $post)
    {
        // Update post status
        $post->status = 'approved';
        $post->approved_by = auth()->id();
        $post->approved_at = now();
        $post->save();

        // Try to notify (don't fail if notification fails)
        try {
            Notification::create([
                'user_id' => $post->user_id,
                'type' => 'post_approved',
                'title' => 'Post Approved',
                'message' => "Your post has been approved!",
                'priority' => 'medium'
            ]);
        } catch (\Exception $e) {
            Log::warning('Failed to create approval notification: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Post approved successfully!'
        ]);
    }

    /**
     * Reject a post
     */
    public function reject(Request $request, Post $post)
    {
        Log::info('Reject method called', ['post_id' => $post->id, 'reason' => $request->input('reason')]);
        
        // Get reason from request
        $reason = $request->input('reason', '');
        
        // Validate reason
        if (empty($reason) || strlen($reason) < 5) {
            Log::info('Validation failed');
            return response()->json([
                'success' => false,
                'message' => 'Rejection reason must be at least 5 characters.'
            ], 200, ['Content-Type' => 'application/json']);
        }

        // Update post status
        $post->status = 'rejected';
        $post->approved_by = auth()->id();
        $post->rejected_reason = $reason;
        $post->rejected_at = now();
        $post->save();

        Log::info('Post updated successfully');

        // Try to notify (don't fail if notification fails)
        try {
            Notification::create([
                'user_id' => $post->user_id,
                'type' => 'post_rejected',
                'title' => 'Post Rejected',
                'message' => "Your post was rejected. Reason: {$reason}",
                'priority' => 'medium'
            ]);
            Log::info('Notification created');
        } catch (\Exception $e) {
            Log::warning('Failed to create rejection notification: ' . $e->getMessage());
        }

        Log::info('Returning success response');
        
        return response()->json([
            'success' => true,
            'message' => 'Post rejected successfully!'
        ], 200, ['Content-Type' => 'application/json']);
    }

    /**
     * Notify creator of approval
     */
    private function notifyCreatorOfApproval($post)
    {
        try {
            Notification::create([
                'user_id' => $post->user_id,
                'type' => 'post_approved',
                'title' => 'Post Approved',
                'message' => "Your post \"{$post->title}\" has been approved and is now visible to all alumni.",
                'priority' => 'medium',
                'action_url' => '/posts/' . $post->id,
                'data' => ['post_id' => $post->id]
            ]);
        } catch (\Exception $e) {
            Log::error('Error notifying creator of approval', [
                'post_id' => $post->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Notify creator of rejection
     */
    private function notifyCreatorOfRejection($post, $reason)
    {
        try {
            Notification::create([
                'user_id' => $post->user_id,
                'type' => 'post_rejected',
                'title' => 'Post Rejected',
                'message' => "Your post \"{$post->title}\" was rejected. Reason: {$reason}",
                'priority' => 'medium',
                'action_url' => '/posts',
                'data' => ['post_id' => $post->id]
            ]);
        } catch (\Exception $e) {
            Log::error('Error notifying creator of rejection', [
                'post_id' => $post->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Notify all alumni of new post
     */
    private function notifyAllAlumniOfNewPost($post)
    {
        try {
            $alumniUsers = User::where('institution_id', $post->institution_id)
                ->where('role', 'alumnus')
                ->where('status', 'approved')
                ->where('id', '!=', $post->user_id)
                ->pluck('id');

            foreach ($alumniUsers as $userId) {
                Notification::create([
                    'user_id' => $userId,
                    'type' => 'post_shared',
                    'title' => 'New Post Shared',
                    'message' => "{$post->user->name} shared a new post: \"{$post->title}\"",
                    'priority' => 'low',
                    'action_url' => '/posts/' . $post->id,
                    'data' => ['post_id' => $post->id]
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error notifying alumni of new post', [
                'post_id' => $post->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Export posts to CSV
     */
    public function export(Request $request)
    {
        try {
            $institutionId = app('current_institution') ?? auth()->user()->institution_id;
            $status = $request->get('status', 'all');

            $query = Post::where('institution_id', $institutionId)
                ->with('user', 'approvedBy');

            if ($status !== 'all') {
                $query->where('status', $status);
            }

            $posts = $query->get();

            $filename = "posts_export_" . now()->format('Y-m-d_H-i-s') . ".csv";
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\""
            ];

            $callback = function () use ($posts) {
                $file = fopen('php://output', 'w');
                
                // Header row
                fputcsv($file, [
                    'ID',
                    'Creator',
                    'Title',
                    'Content',
                    'Status',
                    'Created Date',
                    'Approved By',
                    'Approved Date',
                    'Rejected Reason'
                ]);

                // Data rows
                foreach ($posts as $post) {
                    fputcsv($file, [
                        $post->id,
                        $post->user->name,
                        $post->title,
                        substr($post->content, 0, 100),
                        $post->status,
                        $post->created_at->format('Y-m-d H:i:s'),
                        $post->approvedBy?->name ?? '-',
                        $post->approved_at?->format('Y-m-d H:i:s') ?? '-',
                        $post->rejected_reason ?? '-'
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            Log::error('Error exporting posts', [
                'error' => $e->getMessage()
            ]);

            return redirect()->back()->with('error', 'Error exporting posts');
        }
    }
}
