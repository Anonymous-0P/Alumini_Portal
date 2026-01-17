<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Mail;
use App\Mail\AlumniRegistrationApproval;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'institution_id',
        'name', 
        'email', 
        'password', 
        'role', 
        'department_id', 
        'chapter_id', 
        'usn', 
        'graduation_year', 
        'status', 
        'profile_picture',
        'phone',
        'current_company',
        'current_position',
        'location',
        'address',
        'city',
        'state',
        'country',
        'pincode',
        'assigned_city',
        'linkedin_url',
        'email_verified_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relationships
    public function rsvps()
    {
        return $this->hasMany(EventRsvp::class);
    }
    
    /**
     * Get all stories posted by this user
     */
    public function eventStories()
    {
        return $this->hasMany(EventStory::class);
    }

    /**
     * Get all posts created by this user
     */
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
    
    /**
     * Get connection requests sent by this user
     */
    public function sentConnections()
    {
        return $this->hasMany(Connection::class, 'requester_id');
    }
    
    /**
     * Get connection requests received by this user
     */
    public function receivedConnections()
    {
        return $this->hasMany(Connection::class, 'receiver_id');
    }
    
    /**
     * Get all connections (both sent and received) that are accepted
     */
    public function connections()
    {
        return $this->sentConnections()->accepted()->get()->merge(
            $this->receivedConnections()->accepted()->get()
        );
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function unreadNotifications()
    {
        return $this->hasMany(Notification::class)->where('is_read', false);
    }

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function roleModel()
    {
        return $this->belongsTo(Role::class, 'role', 'name');
    }

    // Role checking methods
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    public function isDepartmentAdmin()
    {
        return $this->role === 'department_admin';
    }

    public function isChapterAdmin()
    {
        return $this->role === 'chapter_admin';
    }

    public function isAlumnus()
    {
        return $this->role === 'alumnus';
    }

    public function isAdmin()
    {
        return in_array($this->role, ['super_admin', 'department_admin', 'chapter_admin']);
    }

    public function canManageUsers()
    {
        $roleModel = $this->roleModel;
        if (!$roleModel) return false;
        
        return in_array('manage_users', $roleModel->permissions ?? []);
    }

    public function canManageEvents()
    {
        $roleModel = $this->roleModel;
        if (!$roleModel) return false;
        
        return in_array('manage_events', $roleModel->permissions ?? []);
    }

    // Status checking methods
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isActive()
    {
        return $this->status === 'approved' && $this->email_verified_at;
    }

    // Accessor for full name with USN
    public function getFullNameAttribute()
    {
        return $this->name . ($this->usn ? " ({$this->usn})" : '');
    }

    // Scope for filtering by status
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }
    
    /**
     * Send approval emails to all super admins
     */
    public function sendApprovalEmailToAdmins()
    {
        try {
            // Get all super admins from the same institution
            $superAdmins = self::where('role', 'super_admin')
                               ->where('status', 'approved')
                               ->where('institution_id', $this->institution_id)
                               ->get();
            
            // If no super admins found, log it and return
            if ($superAdmins->isEmpty()) {
                \Log::warning('No super admins found to send approval emails to', [
                    'user_id' => $this->id,
                    'institution_id' => $this->institution_id
                ]);
                return false;
            }
            
            // For more reliable email sending, use queue or log driver
            $mailDriver = config('mail.default');
            
            // Prepare user data once
            $userData = [
                'id' => $this->id,
                'name' => $this->name,
                'email' => $this->email,
                'usn' => $this->usn,
                'graduation_year' => $this->graduation_year,
                'department' => $this->department ? $this->department->name : null,
                'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')
            ];
            
            \Log::info('Sending registration notification to super admins', [
                'user_id' => $this->id,
                'admin_count' => $superAdmins->count(),
                'mail_driver' => $mailDriver
            ]);
            
            // Send email to each super admin
            $successCount = 0;
            foreach ($superAdmins as $admin) {
                try {
                    // Log the attempt
                    \Log::info('Attempting to send approval email', [
                        'admin_email' => $admin->email,
                        'user_id' => $this->id
                    ]);
                    
                    // Use a simple mail approach to avoid model serialization issues
                    Mail::send('emails.simple-admin-notification', ['user' => $userData], function($message) use ($admin, $userData) {
                        $message->to($admin->email)
                                ->subject('New Alumni Registration Requires Approval - ' . $userData['name']);
                    });
                    
                    $successCount++;
                    \Log::info('Successfully sent approval email to admin', [
                        'admin_email' => $admin->email,
                        'user_id' => $this->id
                    ]);
                } catch (\Exception $e) {
                    // Log the error but continue with other admins
                    \Log::error('Failed to send approval email to admin: ' . $admin->email, [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                        'user_id' => $this->id
                    ]);
                }
            }
            
            \Log::info('Completed sending registration notifications', [
                'user_id' => $this->id,
                'success_count' => $successCount,
                'total_admins' => $superAdmins->count()
            ]);
            
            return $successCount > 0;
        } catch (\Exception $e) {
            // Log the error but don't break the registration process
            \Log::error('Failed to send approval emails to admins', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $this->id
            ]);
            
            return false;
        }
    }
}
