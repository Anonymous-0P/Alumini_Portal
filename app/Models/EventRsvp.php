<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EventRsvp extends Model
{
    use HasFactory;

    protected $table = 'event_rsvps';
    
    protected $fillable = [
        'event_id',
        'user_id',
        'status',
        'is_volunteer'
    ];

    protected $casts = [
        'is_volunteer' => 'boolean',
    ];

    /**
     * Get the event this RSVP belongs to
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the user who made this RSVP
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
