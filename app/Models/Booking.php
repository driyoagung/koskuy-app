<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'kos_id',
        'owner_id',
        'booking_code',
        'start_date',
        'duration_months',
        'total_amount',
        'admin_fee',
        'owner_amount',
        'status',
        'payment_proof',
        'paid_at',
        'confirmed_by_owner_at',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'total_amount' => 'decimal:2',
        'admin_fee' => 'decimal:2',
        'owner_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'confirmed_by_owner_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function kos()
    {
        return $this->belongsTo(KosListing::class, 'kos_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function commission()
    {
        return $this->hasOne(AdminCommission::class);
    }

    // Scope methods
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}