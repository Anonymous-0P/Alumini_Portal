<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'display_name', 
        'description',
        'permissions',
        'hierarchy_level',
        'is_active'
    ];
    
    protected $casts = [
        'permissions' => 'array',
        'is_active' => 'boolean'
    ];
    
    // Relationship with users
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
