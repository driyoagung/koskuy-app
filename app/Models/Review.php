<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'tenant_id',
        'kos_id',
        'rating',
        'review_text',
        'cleanliness_rating',
        'facility_rating',
        'security_rating',
        'location_rating',
        'owner_rating',
        'is_approved',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function kos()
    {
        return $this->belongsTo(KosListing::class, 'kos_id');
    }

    // Scope methods
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeHighRated($query, $minRating = 4)
    {
        return $query->where('rating', '>=', $minRating);
    }
}