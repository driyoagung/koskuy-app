<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KosImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'kos_id',
        'image_url',
        'is_primary',
        'order_index',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function kos()
    {
        return $this->belongsTo(KosListing::class, 'kos_id');
    }

    // Scope methods
    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order_index');
    }
}