<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\PostLike;
use App\Models\PostComment;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display all approved posts for alumni users
     */
    public function index()
    {
        try {
            $institutionId = app('current_institution');
            
            // If no institution is set, try to get it from the authenticated user
            if (!$institutionId && auth()->check()) {
                $institutionId = auth()->user()->institution_id;
            }
            
            if (!$institutionId) {
                return view('posts.index', ['posts' => collect()]);
            }
            
            $posts = Post::forInstitution($institutionId)
                ->approved()
                ->with('user')
                ->orderByDesc('approved_at')
                ->paginate(15);
            
            return view('posts.index', compact('posts'));
        } catch (\Exception $e) {
            Log::error('Error loading posts', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return view('posts.index', ['posts' => collect()]);
        }
    }

    /**
     * Display current user's posts (all statuses)
     */
    public function myPosts()
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        try {
            // Get user's posts grouped by status
            $approvedPosts = Post::where('user_id', $user->id)
                ->approved()
                ->with('approvedBy')
                ->orderByDesc('approved_at')
                ->get();

            $pendingPosts = Post::where('user_id', $user->id)
                ->pending()
                ->orderByDesc('created_at')
                ->get();

            $rejectedPosts = Post::where('user_id', $user->id)
                ->rejected()
                ->with('approvedBy')
                ->orderByDesc('rejected_at')
                ->get();

            return view('posts.my-posts', compact('approvedPosts', 'pendingPosts', 'rejectedPosts'));
        } catch (\Exception $e) {
            Log::error('Error loading my posts', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            
            return view('posts.my-posts', [
                'approvedPosts' => collect(),
                'pendingPosts' => collect(),
                'rejectedPosts' => collect()
            ]);
        }
    }

    /**
     * Show the form for creating a new post (Alumnus and Super Admin)
     */
    public function create()
    {
        $user = auth()->user();
        
        // Only Alumnus and Super Admin can create posts
        if (!$user->isAlumnus() && !$user->isSuperAdmin()) {
            abort(403, 'Only alumni members and administrators can create posts.');
        }
        
        return view('posts.create');
    }

    /**
     * Store a newly created post
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Only Alumnus and Super Admin can create posts
        if (!$user->isAlumnus() && !$user->isSuperAdmin()) {
            abort(403, 'Only alumni members and administrators can create posts.');
        }
        
        // Validate input
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'required|string|min:10|max:5000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120' // 5MB max
        ]);
        
        try {
            $imagePath = null;
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $imagePath = $file->storeAs('posts', $filename, 'public');
            }
            
            // Auto-approve posts by Super Admin, others need approval
            $isSuperAdmin = $user->isSuperAdmin();
            $status = $isSuperAdmin ? 'approved' : 'pending';
            
            // Create the post
            $post = Post::create([
                'institution_id' => app('current_institution'),
                'user_id' => $user->id,
                'title' => $validated['title'],
                'content' => $validated['content'],
                'image_path' => $imagePath,
                'status' => $status,
                'approved_by' => $isSuperAdmin ? $user->id : null,
                'approved_at' => $isSuperAdmin ? now() : null,
            ]);
            
            Log::info('Post created', [
                'post_id' => $post->id,
                'user_id' => $user->id,
                'user_name' => $user->name,
                'status' => $status,
                'is_super_admin' => $isSuperAdmin
            ]);
            
            if ($isSuperAdmin) {
                // Super Admin posts are auto-approved, notify all alumni
                $this->notifyAllAlumniOfNewPost($post);
                
                return redirect()->route('posts.index')
                    ->with('success', 'Your post has been published successfully!');
            } else {
                // Regular posts need approval, notify admins
                $this->notifyAdminsOfNewPost($post, $user);
                
                return redirect()->route('posts.index')
                    ->with('success', 'Your post has been submitted for approval. You will be notified once it is reviewed.');
            }
        } catch (\Exception $e) {
            Log::error('Error creating post', [
                'error' => $e->getMessage(),
                'user_id' => $user->id
            ]);
            
            return back()->with('error', 'An error occurred while creating your post. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display a single post
     */
    public function show(Post $post)
    {
        $institutionId = app('current_institution');
        
        // Check if post belongs to current institution
        if ($post->institution_id !== $institutionId) {
            abort(404);
        }
        
        // Only show approved posts to regular users, admins can see all
        $user = auth()->user();
        if ($post->status !== 'approved' && (!$user || !$user->isAdmin())) {
            abort(403, 'This post is not available.');
        }
        
        return view('posts.show', compact('post'));
    }

    /**
     * Show pending posts for admin approval
     */
    public function pending()
    {
        $user = auth()->user();
        
        // Only Super Admins can view pending posts
        if (!$user->isSuperAdmin()) {
            abort(403, 'Only Super Admins can access this page.');
        }
        
        try {
            $institutionId = app('current_institution');
            
            // If no institution is set, try to get it from the authenticated user
            if (!$institutionId && auth()->check()) {
                $institutionId = auth()->user()->institution_id;
            }
            
            if (!$institutionId) {
                return view('posts.pending', ['posts' => collect()]);
            }
            
            $posts = Post::forInstitution($institutionId)
                ->pending()
                ->with('user')
                ->orderByDesc('created_at')
                ->paginate(15);
            
            return view('posts.pending', compact('posts'));
        } catch (\Exception $e) {
            Log::error('Error loading pending posts', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return view('posts.pending', ['posts' => collect()]);
        }
    }

    /**
     * Approve a post
     */
    public function approve(Post $post)
    {
        $user = auth()->user();
        
        // Only Super Admins can approve posts
        if (!$user->isSuperAdmin()) {
            abort(403, 'Only Super Admins can approve posts.');
        }
        
        $institutionId = app('current_institution');
        
        // Check if post belongs to current institution
        if ($post->institution_id !== $institutionId) {
            abort(404);
        }
        
        try {
            // Update post status
            $post->update([
                'status' => 'approved',
                'approved_by' => $user->id,
                'approved_at' => now()
            ]);
            
            Log::info('Post approved by admin', [
                'post_id' => $post->id,
                'admin_id' => $user->id,
                'admin_name' => $user->name
            ]);
            
            // Notify the post creator
            $this->notifyCreatorOfApproval($post);
            
            // Notify all alumni about the new approved post
            $this->notifyAllAlumniOfNewPost($post);
            
            return redirect()->route('posts.pending')
                ->with('success', 'Post approved successfully. All alumni have been notified.');
        } catch (\Exception $e) {
            Log::error('Error approving post', [
                'post_id' => $post->id,
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'An error occurred while approving the post.');
        }
    }

    /**
     * Reject a post
     */
    public function reject(Request $request, Post $post)
    {
        $user = auth()->user();
        
        // Only Super Admins can reject posts
        if (!$user->isSuperAdmin()) {
            abort(403, 'Only Super Admins can reject posts.');
        }
        
        $institutionId = app('current_institution');
        
        // Check if post belongs to current institution
        if ($post->institution_id !== $institutionId) {
            abort(404);
        }
        
        $validated = $request->validate([
            'reason' => 'required|string|min:5|max:500'
        ]);
        
        try {
            // Update post status
            $post->update([
                'status' => 'rejected',
                'rejected_reason' => $validated['reason'],
                'rejected_at' => now()
            ]);
            
            Log::info('Post rejected by admin', [
                'post_id' => $post->id,
                'admin_id' => $user->id,
                'admin_name' => $user->name,
                'reason' => $validated['reason']
            ]);
            
            // Notify the post creator about rejection
            $this->notifyCreatorOfRejection($post);
            
            return redirect()->route('posts.pending')
                ->with('success', 'Post rejected. The creator has been notified.');
        } catch (\Exception $e) {
            Log::error('Error rejecting post', [
                'post_id' => $post->id,
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'An error occurred while rejecting the post.');
        }
    }

    /**
     * Delete a post (creator or admin only)
     */
    public function destroy(Post $post)
    {
        $user = auth()->user();
        $institutionId = app('current_institution');
        
        // Check if post belongs to current institution
        if ($post->institution_id !== $institutionId) {
            abort(404);
        }
        
        // Only the creator or super admin can delete
        if ($post->user_id !== $user->id && !$user->isSuperAdmin()) {
            abort(403, 'You are not authorized to delete this post.');
        }
        
        try {
            // Delete image if exists
            if ($post->image_path && Storage::disk('public')->exists($post->image_path)) {
                Storage::disk('public')->delete($post->image_path);
            }
            
            $post->delete();
            
            Log::info('Post deleted', [
                'post_id' => $post->id,
                'deleted_by' => $user->id,
                'deleted_by_name' => $user->name
            ]);
            
            return redirect()->route('posts.index')
                ->with('success', 'Post deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting post', [
                'post_id' => $post->id,
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'An error occurred while deleting the post.');
        }
    }

    /**
     * Notify all Super Admins about a new pending post
     */
    private function notifyAdminsOfNewPost(Post $post, User $creator)
    {
        try {
            $superAdmins = User::where('role', 'super_admin')
                ->where('institution_id', $post->institution_id)
                ->where('status', 'approved')
                ->get();
            
            if ($superAdmins->isEmpty()) {
                Log::warning('No super admins found to notify about new post', [
                    'post_id' => $post->id,
                    'institution_id' => $post->institution_id
                ]);
                return false;
            }
            
            foreach ($superAdmins as $admin) {
                try {
                    Notification::create([
                        'user_id' => $admin->id,
                        'type' => 'post_pending_approval',
                        'title' => 'New Post Pending Approval',
                        'message' => "{$creator->name} has submitted a new post for approval",
                        'data' => [
                            'post_id' => $post->id,
                            'creator_id' => $creator->id,
                            'creator_name' => $creator->name,
                            'post_content_preview' => substr($post->content, 0, 100) . '...'
                        ],
                        'action_url' => route('posts.pending'),
                        'icon' => 'fas fa-file-alt',
                        'priority' => 'high'
                    ]);
                    
                    Log::info('Notification created for admin about new post', [
                        'admin_id' => $admin->id,
                        'post_id' => $post->id
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to create notification for admin', [
                        'admin_id' => $admin->id,
                        'post_id' => $post->id,
                        'error' => $e->getMessage()
                    ]);
                }
            }
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to notify admins about new post', [
                'post_id' => $post->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Notify post creator about approval
     */
    private function notifyCreatorOfApproval(Post $post)
    {
        try {
            Notification::create([
                'user_id' => $post->user_id,
                'type' => 'post_approved',
                'title' => 'Your Post Has Been Approved',
                'message' => 'Your post has been approved and is now visible to all alumni members',
                'data' => [
                    'post_id' => $post->id,
                    'approved_by' => $post->approvedBy->name ?? 'Admin'
                ],
                'action_url' => route('posts.show', $post->id),
                'icon' => 'fas fa-check-circle',
                'priority' => 'medium'
            ]);
            
            Log::info('Creator notified about post approval', [
                'post_id' => $post->id,
                'creator_id' => $post->user_id
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to notify creator about post approval', [
                'post_id' => $post->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Notify post creator about rejection
     */
    private function notifyCreatorOfRejection(Post $post)
    {
        try {
            Notification::create([
                'user_id' => $post->user_id,
                'type' => 'post_rejected',
                'title' => 'Your Post Has Been Rejected',
                'message' => 'Your post was not approved. Reason: ' . $post->rejected_reason,
                'data' => [
                    'post_id' => $post->id,
                    'rejection_reason' => $post->rejected_reason
                ],
                'action_url' => route('posts.index'),
                'icon' => 'fas fa-times-circle',
                'priority' => 'medium'
            ]);
            
            Log::info('Creator notified about post rejection', [
                'post_id' => $post->id,
                'creator_id' => $post->user_id
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to notify creator about post rejection', [
                'post_id' => $post->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Notify all alumni about a newly approved post
     */
    private function notifyAllAlumniOfNewPost(Post $post)
    {
        try {
            $alumniUsers = User::where('role', 'alumnus')
                ->where('institution_id', $post->institution_id)
                ->where('status', 'approved')
                ->where('id', '!=', $post->user_id) // Don't notify the creator
                ->get();
            
            if ($alumniUsers->isEmpty()) {
                Log::info('No other alumni found to notify about new post', [
                    'post_id' => $post->id,
                    'institution_id' => $post->institution_id
                ]);
                return false;
            }
            
            $creatorName = $post->user->name;
            $postTitle = $post->title ?: 'New Post';
            
            foreach ($alumniUsers as $alumni) {
                try {
                    Notification::create([
                        'user_id' => $alumni->id,
                        'type' => 'post_shared',
                        'title' => 'New Post Shared',
                        'message' => "{$creatorName} shared: {$postTitle}",
                        'data' => [
                            'post_id' => $post->id,
                            'creator_id' => $post->user_id,
                            'creator_name' => $creatorName,
                            'post_title' => $postTitle
                        ],
                        'action_url' => route('posts.show', $post->id),
                        'icon' => 'fas fa-share-alt',
                        'priority' => 'low'
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to create notification for alumni', [
                        'alumni_id' => $alumni->id,
                        'post_id' => $post->id,
                        'error' => $e->getMessage()
                    ]);
                }
            }
            
            Log::info('All alumni notified about new approved post', [
                'post_id' => $post->id,
                'alumni_count' => $alumniUsers->count()
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to notify alumni about new post', [
                'post_id' => $post->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Toggle like on a post
     */
    public function toggleLike(Post $post)
    {
        try {
            $user = auth()->user();
            
            // Check if post is approved
            if (!$post->isApproved()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only like approved posts.'
                ], 403);
            }
            
            // Check if user already liked this post
            $existingLike = PostLike::where('post_id', $post->id)
                ->where('user_id', $user->id)
                ->first();
            
            if ($existingLike) {
                // Unlike
                $existingLike->delete();
                $liked = false;
                $message = 'Post unliked';
            } else {
                // Like
                PostLike::create([
                    'post_id' => $post->id,
                    'user_id' => $user->id
                ]);
                $liked = true;
                $message = 'Post liked';
                
                // Notify post owner (if not liking own post)
                if ($post->user_id !== $user->id) {
                    $this->notifyPostOwnerOfLike($post, $user);
                }
            }
            
            return response()->json([
                'success' => true,
                'liked' => $liked,
                'likes_count' => $post->likes()->count(),
                'message' => $message
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error toggling like', [
                'post_id' => $post->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred. Please try again.'
            ], 500);
        }
    }

    /**
     * Get likes for a post
     */
    public function getLikes(Post $post)
    {
        $likes = $post->likes()->with('user:id,name,profile_picture')->get();
        
        return response()->json([
            'success' => true,
            'likes' => $likes,
            'count' => $likes->count()
        ]);
    }

    /**
     * Add a comment to a post
     */
    public function addComment(Request $request, Post $post)
    {
        try {
            $request->validate([
                'content' => 'required|string|min:1|max:1000',
                'parent_id' => 'nullable|exists:post_comments,id'
            ]);
            
            $user = auth()->user();
            
            // Check if post is approved
            if (!$post->isApproved()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only comment on approved posts.'
                ], 403);
            }
            
            $comment = PostComment::create([
                'post_id' => $post->id,
                'user_id' => $user->id,
                'content' => $request->content,
                'parent_id' => $request->parent_id
            ]);
            
            // Load user relationship
            $comment->load('user:id,name,profile_picture');
            
            // Notify post owner (if not commenting on own post)
            if ($post->user_id !== $user->id) {
                $this->notifyPostOwnerOfComment($post, $user, $comment);
            }
            
            // If this is a reply, notify the parent comment owner
            if ($request->parent_id) {
                $parentComment = PostComment::find($request->parent_id);
                if ($parentComment && $parentComment->user_id !== $user->id) {
                    $this->notifyCommentOwnerOfReply($parentComment, $user, $comment);
                }
            }
            
            Log::info('Comment added to post', [
                'post_id' => $post->id,
                'comment_id' => $comment->id,
                'user_id' => $user->id
            ]);
            
            return response()->json([
                'success' => true,
                'comment' => [
                    'id' => $comment->id,
                    'content' => $comment->content,
                    'created_at' => $comment->created_at->diffForHumans(),
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'profile_picture' => $user->profile_picture
                    ],
                    'can_delete' => true
                ],
                'comments_count' => $post->allComments()->count(),
                'message' => 'Comment added successfully'
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->errors()['content'][0] ?? 'Invalid comment'
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error adding comment', [
                'post_id' => $post->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred. Please try again.'
            ], 500);
        }
    }

    /**
     * Get comments for a post
     */
    public function getComments(Post $post)
    {
        $comments = $post->comments()->get()->map(function($comment) {
            return [
                'id' => $comment->id,
                'content' => $comment->content,
                'created_at' => $comment->created_at->diffForHumans(),
                'user' => [
                    'id' => $comment->user->id,
                    'name' => $comment->user->name,
                    'profile_picture' => $comment->user->profile_picture
                ],
                'can_delete' => $comment->canDelete(auth()->user()),
                'replies' => $comment->replies->map(function($reply) {
                    return [
                        'id' => $reply->id,
                        'content' => $reply->content,
                        'created_at' => $reply->created_at->diffForHumans(),
                        'user' => [
                            'id' => $reply->user->id,
                            'name' => $reply->user->name,
                            'profile_picture' => $reply->user->profile_picture
                        ],
                        'can_delete' => $reply->canDelete(auth()->user())
                    ];
                })
            ];
        });
        
        return response()->json([
            'success' => true,
            'comments' => $comments,
            'count' => $post->allComments()->count()
        ]);
    }

    /**
     * Delete a comment
     */
    public function deleteComment(Post $post, PostComment $comment)
    {
        try {
            $user = auth()->user();
            
            // Check if comment belongs to this post
            if ($comment->post_id !== $post->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Comment not found.'
                ], 404);
            }
            
            // Check if user can delete this comment
            if (!$comment->canDelete($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to delete this comment.'
                ], 403);
            }
            
            $comment->delete();
            
            Log::info('Comment deleted', [
                'post_id' => $post->id,
                'comment_id' => $comment->id,
                'deleted_by' => $user->id
            ]);
            
            return response()->json([
                'success' => true,
                'comments_count' => $post->allComments()->count(),
                'message' => 'Comment deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error deleting comment', [
                'post_id' => $post->id,
                'comment_id' => $comment->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred. Please try again.'
            ], 500);
        }
    }

    /**
     * Notify post owner about a new like
     */
    private function notifyPostOwnerOfLike(Post $post, User $liker)
    {
        try {
            Notification::create([
                'user_id' => $post->user_id,
                'type' => 'post_liked',
                'title' => 'Someone liked your post',
                'message' => "{$liker->name} liked your post" . ($post->title ? ": {$post->title}" : ""),
                'data' => [
                    'post_id' => $post->id,
                    'liker_id' => $liker->id,
                    'liker_name' => $liker->name
                ],
                'action_url' => route('posts.show', $post->id),
                'icon' => 'fas fa-heart',
                'priority' => 'low'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to notify post owner of like', [
                'post_id' => $post->id,
                'liker_id' => $liker->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Notify post owner about a new comment
     */
    private function notifyPostOwnerOfComment(Post $post, User $commenter, PostComment $comment)
    {
        try {
            Notification::create([
                'user_id' => $post->user_id,
                'type' => 'post_commented',
                'title' => 'Someone commented on your post',
                'message' => "{$commenter->name} commented: \"" . Str::limit($comment->content, 50) . "\"",
                'data' => [
                    'post_id' => $post->id,
                    'comment_id' => $comment->id,
                    'commenter_id' => $commenter->id,
                    'commenter_name' => $commenter->name
                ],
                'action_url' => route('posts.show', $post->id),
                'icon' => 'fas fa-comment',
                'priority' => 'medium'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to notify post owner of comment', [
                'post_id' => $post->id,
                'commenter_id' => $commenter->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Notify comment owner about a reply
     */
    private function notifyCommentOwnerOfReply(PostComment $parentComment, User $replier, PostComment $reply)
    {
        try {
            Notification::create([
                'user_id' => $parentComment->user_id,
                'type' => 'comment_replied',
                'title' => 'Someone replied to your comment',
                'message' => "{$replier->name} replied: \"" . Str::limit($reply->content, 50) . "\"",
                'data' => [
                    'post_id' => $parentComment->post_id,
                    'comment_id' => $parentComment->id,
                    'reply_id' => $reply->id,
                    'replier_id' => $replier->id,
                    'replier_name' => $replier->name
                ],
                'action_url' => route('posts.show', $parentComment->post_id),
                'icon' => 'fas fa-reply',
                'priority' => 'medium'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to notify comment owner of reply', [
                'parent_comment_id' => $parentComment->id,
                'replier_id' => $replier->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}
