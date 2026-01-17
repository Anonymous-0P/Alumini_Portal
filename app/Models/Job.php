<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'institution_id',
        'title',
        'company',
        'location',
        'job_type',
        'experience_level',
        'salary_min',
        'salary_max',
        'currency',
        'description',
        'requirements',
        'benefits',
        'application_url',
        'application_email',
        'application_deadline',
        'is_featured',
        'is_active',
        'posted_by',
        'contact_person',
        'contact_email',
        'contact_phone',
        'skills_required',
        'department_preference',
        'status',
        'approved_by',
        'approved_at',
        'rejected_reason',
        'rejected_at'
    ];

    protected $casts = [
        'application_deadline' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'skills_required' => 'array',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2'
    ];

    // Relationships
    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    public function poster()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_preference');
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByInstitution($query, $institutionId)
    {
        return $query->where('institution_id', $institutionId);
    }

    public function scopeByJobType($query, $type)
    {
        return $query->where('job_type', $type);
    }

    public function scopeByExperienceLevel($query, $level)
    {
        return $query->where('experience_level', $level);
    }

    // Approval Status Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // Status Helper Methods
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">Pending</span>',
            'approved' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">Approved</span>',
            'rejected' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">Rejected</span>',
            default => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">Unknown</span>'
        };
    }

    // Accessors
    public function getFormattedSalaryAttribute()
    {
        if ($this->salary_min && $this->salary_max) {
            return $this->currency . ' ' . number_format($this->salary_min) . ' - ' . number_format($this->salary_max);
        } elseif ($this->salary_min) {
            return $this->currency . ' ' . number_format($this->salary_min) . '+';
        } elseif ($this->salary_max) {
            return 'Up to ' . $this->currency . ' ' . number_format($this->salary_max);
        }
        return null;
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getDaysLeftAttribute()
    {
        if (!$this->application_deadline) {
            return null;
        }
        
        $deadline = $this->application_deadline;
        $now = now();
        
        if ($deadline->isPast()) {
            return 0;
        }
        
        return $now->diffInDays($deadline);
    }

    public function getJobTypeColorAttribute()
    {
        $colors = [
            'full-time' => 'bg-green-100 text-green-800',
            'part-time' => 'bg-blue-100 text-blue-800',
            'contract' => 'bg-yellow-100 text-yellow-800',
            'internship' => 'bg-purple-100 text-purple-800',
            'remote' => 'bg-indigo-100 text-indigo-800',
        ];

        return $colors[$this->job_type] ?? 'bg-gray-100 text-gray-800';
    }

    public function getExperienceLevelColorAttribute()
    {
        $colors = [
            'entry' => 'bg-green-100 text-green-800',
            'mid' => 'bg-blue-100 text-blue-800',
            'senior' => 'bg-orange-100 text-orange-800',
            'lead' => 'bg-red-100 text-red-800',
        ];

        return $colors[$this->experience_level] ?? 'bg-gray-100 text-gray-800';
    }

    public function getIsExpiredAttribute()
    {
        return $this->application_deadline && $this->application_deadline->isPast();
    }

    // Methods
    public function isApplicable()
    {
        return $this->is_active && !$this->is_expired;
    }
}
