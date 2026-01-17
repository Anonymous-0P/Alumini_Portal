<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display a listing of notifications
     */
    public function index(Request $request)
    {
        $query = Auth::user()->notifications()->orderBy('created_at', 'desc');

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by read status
        if ($request->filled('status')) {
            if ($request->status === 'unread') {
                $query->where('is_read', false);
            } elseif ($request->status === 'read') {
                $query->where('is_read', true);
            }
        }

        $notifications = $query->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Get unread notifications count (for badge)
     */
    public function getUnreadCount(Request $request)
    {
        $user = Auth::user();
        $count = $user->notifications()->where('is_read', false)->count();
        
        // Log for debugging
        \Log::info('Unread notification count', [
            'user_id' => $user->id,
            'unread_count' => $count
        ]);
        
        // If this is an AJAX request or specifically wants JSON
        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json(['count' => $count]);
        }
        
        // For direct browser access, show a simple view
        return view('notifications.count', ['count' => $count]);
    }

    /**
     * Get recent notifications (for dropdown)
     */
    public function getRecent(Request $request)
    {
        // Force refresh of notifications to ensure we have the latest data
        $user = Auth::user();
        
        // Get all notifications for this user
        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        // Get unread count directly from database for accuracy
        $unreadCount = $user->notifications()->where('is_read', false)->count();
        
        // Log for debugging
        \Log::info('Notifications data', [
            'user_id' => $user->id,
            'total_notifications' => $notifications->count(),
            'unread_count' => $unreadCount,
            'notification_ids' => $notifications->pluck('id'),
        ]);
            
        $mappedNotifications = $notifications->map(function($notification) {
            return [
                'id' => $notification->id,
                'title' => $notification->title,
                'message' => $notification->message,
                'time_ago' => $notification->time_ago,
                'is_read' => (bool)$notification->is_read,
                'priority' => $notification->priority,
                'type' => $notification->type,
                'type_icon' => $notification->type_icon,
                'action_url' => $notification->action_url
            ];
        });
        
        // If this is an AJAX request or specifically wants JSON
        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'notifications' => $mappedNotifications->values()->toArray(),
                'unread_count' => $unreadCount
            ], 200, ['Content-Type' => 'application/json']);
        }
        
        // For direct browser access, show a view
        $unreadCount = Auth::user()->unreadNotifications()->count();
        return view('notifications.recent', compact('notifications', 'unreadCount'));
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Notification $notification)
    {
        // Check if notification belongs to current user
        if ($notification->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->markAsRead();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read'
            ]);
        }

        return back()->with('success', 'Notification marked as read');
    }

    /**
     * Mark notification as unread
     */
    public function markAsUnread(Notification $notification)
    {
        // Check if notification belongs to current user
        if ($notification->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->markAsUnread();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification marked as unread'
            ]);
        }

        return back()->with('success', 'Notification marked as unread');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        Auth::user()->notifications()->where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now()
        ]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read'
            ]);
        }

        return back()->with('success', 'All notifications marked as read');
    }

    /**
     * Delete notification
     */
    public function destroy(Notification $notification)
    {
        // Check if notification belongs to current user
        if ($notification->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification deleted'
            ]);
        }

        return back()->with('success', 'Notification deleted');
    }

    /**
     * Handle notification click (mark as read and redirect)
     */
    public function handleClick(Notification $notification)
    {
        // Check if notification belongs to current user
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        // Mark as read if not already read
        if (!$notification->is_read) {
            $notification->markAsRead();
        }

        // Redirect to action URL or back
        if ($notification->action_url) {
            return redirect($notification->action_url);
        }

        return back();
    }
    
    /**
     * Check for new event registrations (for real-time notifications)
     */
    public function checkNewEventRegistrations(Request $request)
    {
        // Only super admins can access this endpoint
        if (!Auth::user()->isSuperAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        // Get the last notification key the client knows about
        $lastKnownKey = $request->input('last_key', '');
        
        // Get the latest notification key from cache
        $latestKey = \Cache::get('latest_event_registration', '');
        
        // If there's a new notification and it's different from what the client knows
        if ($latestKey && $latestKey !== $lastKnownKey) {
            // Get the notification data from cache
            $notificationData = \Cache::get($latestKey);
            
            if ($notificationData) {
                return response()->json([
                    'has_new' => true,
                    'key' => $latestKey,
                    'notification' => $notificationData
                ]);
            }
        }
        
        // No new notifications
        return response()->json([
            'has_new' => false,
            'key' => $lastKnownKey
        ]);
    }
    
    /**
     * Check for new connection requests (for real-time notifications)
     */
    public function checkNewConnectionRequests(Request $request)
    {
        $user = Auth::user();
        
        // Get the last notification key the client knows about
        $lastKnownKey = $request->input('last_key', '');
        
        // Get the latest notification key from cache for this user
        $latestKey = \Cache::get('latest_connection_request_' . $user->id, '');
        
        // If there's a new notification and it's different from what the client knows
        if ($latestKey && $latestKey !== $lastKnownKey) {
            // Get the notification data from cache
            $notificationData = \Cache::get($latestKey);
            
            if ($notificationData) {
                return response()->json([
                    'has_new' => true,
                    'key' => $latestKey,
                    'notification' => $notificationData
                ]);
            }
        }
        
        // Check for connection accepted notifications
        $latestAcceptedKey = \Cache::get('latest_connection_accepted_' . $user->id, '');
        
        if ($latestAcceptedKey && $latestAcceptedKey !== $lastKnownKey) {
            // Get the notification data from cache
            $notificationData = \Cache::get($latestAcceptedKey);
            
            if ($notificationData) {
                return response()->json([
                    'has_new' => true,
                    'key' => $latestAcceptedKey,
                    'notification' => $notificationData
                ]);
            }
        }
        
        // No new notifications
        return response()->json([
            'has_new' => false,
            'key' => $lastKnownKey
        ]);
    }
}
