<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KosListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'title',
        'description',
        'address',
        'city',
        'gmaps_link', 
        'price_per_month',
        'room_size',
        'room_type',
        'bathroom_type',
        'total_rooms',
        'available_rooms',
        'is_available',
        'is_verified',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'price_per_month' => 'decimal:2',
        'is_available' => 'boolean',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
    ];

    // Relationships
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function facilities()
    {
        return $this->hasMany(KosFacility::class, 'kos_id');
    }

    public function images()
    {
        return $this->hasMany(KosImage::class, 'kos_id');
    }

    public function rules()
    {
        return $this->hasMany(KosRule::class, 'kos_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'kos_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'kos_id');
    }

    // Scope methods
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeByCity($query, $city)
    {
        return $query->where('city', $city);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('room_type', $type);
    }

    // Accessor untuk memastikan link Google Maps valid
    public function getGmapsLinkAttribute($value)
    {
        if ($value && !str_starts_with($value, 'http')) {
            return 'https://' . $value;
        }
        return $value;
    }
}