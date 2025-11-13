<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role',
        'email',
        'password',
        'full_name',
        'phone',
        'avatar_url',
        'is_verified',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_verified' => 'boolean',
    ];

    // Accessor untuk format nomor WhatsApp
    public function getWhatsappPhoneAttribute()
    {
        if (!$this->phone) {
            return null;
        }

        // Hapus semua karakter non-digit
        $cleanPhone = preg_replace('/[^0-9]/', '', $this->phone);

        // Jika diawali dengan 0, ganti dengan 62 (kode Indonesia)
        if (substr($cleanPhone, 0, 1) === '0') {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }

        return $cleanPhone;
    }

    // Accessor untuk format display nomor
    public function getFormattedPhoneAttribute()
    {
        if (!$this->phone) {
            return null;
        }

        $cleanPhone = preg_replace('/[^0-9]/', '', $this->phone);

        // Format: 0812-3456-7890
        if (strlen($cleanPhone) === 12) {
            return substr($cleanPhone, 0, 4) . '-' . substr($cleanPhone, 4, 4) . '-' . substr($cleanPhone, 8);
        }

        // Format: +62 812-3456-7890
        if (strlen($cleanPhone) === 13) {
            return '+62 ' . substr($cleanPhone, 2, 3) . '-' . substr($cleanPhone, 5, 4) . '-' . substr($cleanPhone, 9);
        }

        return $this->phone;
    }

    // Relationships
    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    public function kosListings()
    {
        return $this->hasMany(KosListing::class, 'owner_id');
    }

    public function bookingsAsTenant()
    {
        return $this->hasMany(Booking::class, 'tenant_id');
    }

    public function bookingsAsOwner()
    {
        return $this->hasMany(Booking::class, 'owner_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'tenant_id');
    }

    // Scope methods
    public function scopeTenants($query)
    {
        return $query->where('role', 'tenant');
    }

    public function scopeOwners($query)
    {
        return $query->where('role', 'owner');
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }
}