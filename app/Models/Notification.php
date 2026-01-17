<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'institution_id',
        'type',
        'title',
        'message',
        'data',
        'is_read',
        'read_at',
        'action_url',
        'icon',
        'priority'
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Accessors
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getPriorityColorAttribute()
    {
        $colors = [
            'low' => 'bg-gray-100 text-gray-800',
            'medium' => 'bg-blue-100 text-blue-800',
            'high' => 'bg-red-100 text-red-800',
        ];

        return $colors[$this->priority] ?? 'bg-gray-100 text-gray-800';
    }

    public function getTypeIconAttribute()
    {
        $icons = [
            'event_registration' => 'fas fa-calendar-plus',
            'job_application' => 'fas fa-briefcase',
            'job_pending_approval' => 'fas fa-briefcase',
            'job_approved' => 'fas fa-check-circle',
            'job_rejected' => 'fas fa-times-circle',
            'user_registration' => 'fas fa-user-plus',
            'event_update' => 'fas fa-calendar-edit',
            'job_update' => 'fas fa-briefcase-edit',
            'connection_request' => 'fas fa-user-plus',
            'connection_accepted' => 'fas fa-handshake',
            'post_pending_approval' => 'fas fa-file-alt',
            'post_approved' => 'fas fa-check-circle',
            'post_rejected' => 'fas fa-times-circle',
            'post_shared' => 'fas fa-share-alt',
            'system' => 'fas fa-cog',
        ];

        return $this->icon ?: ($icons[$this->type] ?? 'fas fa-bell');
    }

    // Methods
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now()
        ]);
    }

    public function markAsUnread()
    {
        $this->update([
            'is_read' => false,
            'read_at' => null
        ]);
    }

    // Static methods for creating notifications
    public static function createEventRegistration($eventId, $userId, $eventTitle, $userName)
    {
        // Notify super admins about new event registration
        $superAdmins = User::where('role', 'super_admin')->get();
        
        foreach ($superAdmins as $admin) {
            self::create([
                'user_id' => $admin->id,
                'type' => 'event_registration',
                'title' => 'New Event Registration',
                'message' => "{$userName} registered for event: {$eventTitle}",
                'data' => [
                    'event_id' => $eventId,
                    'registered_user_id' => $userId,
                    'event_title' => $eventTitle,
                    'user_name' => $userName
                ],
                'action_url' => route('events.registrations', $eventId),
                'priority' => 'medium'
            ]);
        }
    }

    public static function createJobApplication($jobId, $userId, $jobTitle, $userName)
    {
        // Notify super admins about new job application
        $superAdmins = User::where('role', 'super_admin')->get();
        
        foreach ($superAdmins as $admin) {
            self::create([
                'user_id' => $admin->id,
                'type' => 'job_application',
                'title' => 'New Job Application',
                'message' => "{$userName} applied for job: {$jobTitle}",
                'data' => [
                    'job_id' => $jobId,
                    'applicant_user_id' => $userId,
                    'job_title' => $jobTitle,
                    'user_name' => $userName
                ],
                'action_url' => route('jobs.applicants', $jobId),
                'priority' => 'high'
            ]);
        }
    }

    public static function createUserRegistration($userId, $userName, $userEmail)
    {
        try {
            // Notify super admins about new user registration
            $superAdmins = User::where('role', 'super_admin')->get();
            
            // Log the number of super admins found
            \Log::info('Creating notifications for super admins', [
                'admin_count' => $superAdmins->count(),
                'user_id' => $userId
            ]);
            
            if ($superAdmins->isEmpty()) {
                \Log::warning('No super admins found to create notifications for', [
                    'user_id' => $userId
                ]);
                return false;
            }
            
            foreach ($superAdmins as $admin) {
                try {
                    // Create safe URLs with proper error handling
                    $approveUrl = '#';
                    $rejectUrl = '#';
                    $actionUrl = '#';
                    
                    if ($userId) {
                        try {
                            $approveUrl = route('admin.users.approve', ['user' => $userId]);
                            $rejectUrl = route('admin.users.reject', ['user' => $userId]);
                            $actionUrl = route('admin.users.show', ['user' => $userId]);
                        } catch (\Exception $routeEx) {
                            \Log::warning('Failed to generate routes for notification', [
                                'error' => $routeEx->getMessage(),
                                'user_id' => $userId
                            ]);
                        }
                    }
                    
                    self::create([
                        'user_id' => $admin->id,
                        'type' => 'user_registration',
                        'title' => 'New User Registration',
                        'message' => "New alumni {$userName} ({$userEmail}) has registered and requires approval",
                        'data' => [
                            'registered_user_id' => $userId,
                            'user_name' => $userName,
                            'user_email' => $userEmail,
                            'requires_approval' => true,
                            'approve_url' => $approveUrl,
                            'reject_url' => $rejectUrl
                        ],
                        'action_url' => $actionUrl,
                        'icon' => 'fas fa-user-check',
                        'priority' => 'high'
                    ]);
                    
                    \Log::info('Created notification for super admin', [
                        'admin_id' => $admin->id,
                        'admin_email' => $admin->email,
                        'user_id' => $userId
                    ]);
                } catch (\Exception $notifEx) {
                    \Log::error('Failed to create notification for admin', [
                        'admin_id' => $admin->id,
                        'admin_email' => $admin->email,
                        'error' => $notifEx->getMessage(),
                        'user_id' => $userId
                    ]);
                }
            }
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to create notifications for super admins', [
                'error' => $e->getMessage(),
                'user_id' => $userId
            ]);
            return false;
        }
    }
    
    /**
     * Create a notification for a connection request
     *
     * @param int $connectionId
     * @param int $requesterId
     * @param int $receiverId
     * @param string $requesterName
     * @param string|null $message
     * @return bool
     */
    public static function createConnectionRequest($connectionId, $requesterId, $receiverId, $requesterName, $message = null)
    {
        try {
            // Create notification for the receiver
            self::create([
                'user_id' => $receiverId,
                'type' => 'connection_request',
                'title' => 'New Connection Request',
                'message' => $requesterName . ' wants to connect with you' . ($message ? ': "' . Str::limit($message, 50) . '"' : ''),
                'data' => [
                    'connection_id' => $connectionId,
                    'requester_id' => $requesterId,
                    'requester_name' => $requesterName,
                    'message' => $message
                ],
                'is_read' => false,
                'action_url' => route('connections.index'),
                'icon' => 'fas fa-user-plus',
                'priority' => 'medium'
            ]);
            
            // Create a browser notification for the receiver
            try {
                // Store notification data in cache for 5 minutes
                $cacheKey = 'connection_request_' . $connectionId . '_' . time();
                $notificationData = [
                    'type' => 'connection_request',
                    'title' => 'New Connection Request',
                    'message' => $requesterName . ' wants to connect with you',
                    'action_url' => route('connections.index'),
                    'notification_id' => 'conn_req_' . $connectionId . '_' . time(),
                    'timestamp' => now()->timestamp
                ];
                
                \Cache::put($cacheKey, $notificationData, now()->addMinutes(5));
                \Cache::put('latest_connection_request_' . $receiverId, $cacheKey, now()->addMinutes(5));
                
                // Log for debugging
                \Log::info('Connection request notification created', [
                    'connection_id' => $connectionId,
                    'requester_id' => $requesterId,
                    'receiver_id' => $receiverId
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to create browser notification for connection request', [
                    'error' => $e->getMessage(),
                    'connection_id' => $connectionId
                ]);
            }
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to create connection request notification', [
                'error' => $e->getMessage(),
                'connection_id' => $connectionId,
                'requester_id' => $requesterId,
                'receiver_id' => $receiverId
            ]);
            return false;
        }
    }
    
    /**
     * Create a notification for an accepted connection request
     *
     * @param int $connectionId
     * @param int $requesterId
     * @param int $receiverId
     * @param string $receiverName
     * @return bool
     */
    public static function createConnectionAccepted($connectionId, $requesterId, $receiverId, $receiverName)
    {
        try {
            // Create notification for the requester
            self::create([
                'user_id' => $requesterId,
                'type' => 'connection_accepted',
                'title' => 'Connection Request Accepted',
                'message' => $receiverName . ' accepted your connection request',
                'data' => [
                    'connection_id' => $connectionId,
                    'receiver_id' => $receiverId,
                    'receiver_name' => $receiverName
                ],
                'is_read' => false,
                'action_url' => route('connections.index'),
                'icon' => 'fas fa-handshake',
                'priority' => 'medium'
            ]);
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to create connection accepted notification', [
                'error' => $e->getMessage(),
                'connection_id' => $connectionId,
                'requester_id' => $requesterId,
                'receiver_id' => $receiverId
            ]);
            return false;
        }
    }
}
