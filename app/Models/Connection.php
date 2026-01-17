<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Connection extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'requester_id',
        'receiver_id',
        'message',
        'status',
        'accepted_at',
        'rejected_at'
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];
    
    /**
     * Get the user who requested the connection.
     */
    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }
    
    /**
     * Get the user who received the connection request.
     */
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
    
    /**
     * Scope a query to only include pending connections.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
    
    /**
     * Scope a query to only include accepted connections.
     */
    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }
    
    /**
     * Scope a query to only include rejected connections.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
