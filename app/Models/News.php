<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = ['title','content','category','scope','scope_id','created_by','published_at','institution_id'];
    
    protected $casts = [
        'published_at' => 'datetime',
    ];
    
    /**
     * Get the user who created the news article
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    /**
     * Get the institution this news belongs to
     */
    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }
    
    /**
     * Get category badge color class
     */
    public function getCategoryColorAttribute()
    {
        return match($this->category) {
            'institutional' => 'bg-green-100 text-green-800',
            'alumni-success' => 'bg-blue-100 text-blue-800',
            'events' => 'bg-purple-100 text-purple-800',
            'achievements' => 'bg-yellow-100 text-yellow-800',
            'announcements' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }
    
    /**
     * Get formatted category name
     */
    public function getCategoryNameAttribute()
    {
        return ucwords(str_replace('-', ' ', $this->category ?? 'General'));
    }
}
