<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'user_id',
        'status',
        'cover_letter',
        'resume_path',
        'additional_info',
        'applied_at',
        'reviewed_at',
        'reviewer_notes',
        'reviewed_by'
    ];

    protected $casts = [
        'additional_info' => 'array',
        'applied_at' => 'datetime',
        'reviewed_at' => 'datetime'
    ];

    // Relationships
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeReviewed($query)
    {
        return $query->where('status', 'reviewed');
    }

    public function scopeShortlisted($query)
    {
        return $query->where('status', 'shortlisted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeHired($query)
    {
        return $query->where('status', 'hired');
    }

    public function scopeForJob($query, $jobId)
    {
        return $query->where('job_id', $jobId);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Accessors
    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'reviewed' => 'bg-blue-100 text-blue-800',
            'shortlisted' => 'bg-green-100 text-green-800',
            'rejected' => 'bg-red-100 text-red-800',
            'hired' => 'bg-purple-100 text-purple-800',
        ];

        return $colors[$this->status] ?? 'bg-gray-100 text-gray-800';
    }

    public function getTimeAgoAttribute()
    {
        return $this->applied_at->diffForHumans();
    }

    // Methods
    public function canBeWithdrawn()
    {
        return in_array($this->status, ['pending', 'reviewed']);
    }

    public function markAsReviewed($reviewerId = null, $notes = null)
    {
        $this->update([
            'status' => 'reviewed',
            'reviewed_at' => now(),
            'reviewed_by' => $reviewerId,
            'reviewer_notes' => $notes
        ]);
    }

    public function shortlist($reviewerId = null, $notes = null)
    {
        $this->update([
            'status' => 'shortlisted',
            'reviewed_at' => now(),
            'reviewed_by' => $reviewerId,
            'reviewer_notes' => $notes
        ]);
    }

    public function reject($reviewerId = null, $notes = null)
    {
        $this->update([
            'status' => 'rejected',
            'reviewed_at' => now(),
            'reviewed_by' => $reviewerId,
            'reviewer_notes' => $notes
        ]);
    }

    public function hire($reviewerId = null, $notes = null)
    {
        $this->update([
            'status' => 'hired',
            'reviewed_at' => now(),
            'reviewed_by' => $reviewerId,
            'reviewer_notes' => $notes
        ]);
    }
}
