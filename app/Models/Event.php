<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'institution_id',
        'title',
        'event_type',
        'description',
        'start_at',
        'end_at',
        'location',
        'address',
        'city',
        'state',
        'country',
        'pincode',
        'max_attendees',
        'registration_deadline',
        'registration_start_at',
        'registration_end_at',
        'target_type',
        'target_id',
        'department_id',
        'created_by',
        'is_featured',
        'requires_approval',
        'story_count'
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'registration_deadline' => 'datetime',
        'registration_start_at' => 'datetime',
        'registration_end_at' => 'datetime',
        'is_featured' => 'boolean',
        'requires_approval' => 'boolean',
    ];

    /**
     * Get the institution that owns the event
     */
    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    /**
     * Get the user who created the event
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the department if event is department-specific
     */
    public function department()
    {
        return $this->belongsTo(Department::class, 'target_id');
    }

    /**
     * Get all RSVPs for this event
     */
    public function rsvps()
    {
        return $this->hasMany(EventRsvp::class);
    }

    /**
     * Get confirmed attendees
     */
    public function attendees()
    {
        return $this->hasMany(EventRsvp::class)->where('status', 'going');
    }

    /**
     * Check if event is full
     */
    public function isFull()
    {
        if (!$this->max_attendees) {
            return false;
        }
        
        return $this->attendees()->count() >= $this->max_attendees;
    }

    /**
     * Check if registration is open
     */
    public function isRegistrationOpen()
    {
        if ($this->registration_deadline && now() > $this->registration_deadline) {
            return false;
        }
        
        if (now() > $this->start_at) {
            return false;
        }
        
        return !$this->isFull();
    }

    /**
     * Get event status
     */
    public function getStatusAttribute()
    {
        if (now() > $this->end_at) {
            return 'completed';
        } elseif (now() > $this->start_at) {
            return 'ongoing';
        } else {
            return 'upcoming';
        }
    }

    /**
     * Scope for upcoming events
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_at', '>', now());
    }

    /**
     * Scope for past events
     */
    public function scopePast($query)
    {
        return $query->where('end_at', '<', now());
    }

    /**
     * Scope for featured events
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
    
    /**
     * Scope for department events
     */
    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }
    
    /**
     * Scope for city-based events (for chapter admins)
     */
    public function scopeByCity($query, $city)
    {
        return $query->where('city', $city);
    }
    
    /**
     * Get all stories for this event
     */
    public function stories()
    {
        return $this->hasMany(EventStory::class);
    }
    
    /**
     * Get published stories for this event
     */
    public function publishedStories()
    {
        return $this->stories()->where('status', 'published');
    }
}
