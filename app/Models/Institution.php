<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Institution extends Model
{
    protected $fillable = ['name','subdomain','brand_logo','logo_path','brand_color_primary','brand_color_accent','smtp_settings'];
    protected $casts = ['smtp_settings' => 'array'];

    /**
     * Get the logo URL attribute
     */
    public function getLogoUrlAttribute()
    {
        if (!$this->brand_logo) {
            return null;
        }
        
        // If it's already a full URL, return as is
        if (filter_var($this->brand_logo, FILTER_VALIDATE_URL)) {
            return $this->brand_logo;
        }
        
        // Otherwise, it's a storage path, so prepend the storage URL
        return asset('storage/' . $this->brand_logo);
    }

    /**
     * Get all users belonging to this institution
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all departments belonging to this institution
     */
    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    /**
     * Get all events belonging to this institution
     */
    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
