<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KosFacility extends Model
{
    use HasFactory;

    protected $fillable = [
        'kos_id',
        'facility_type',
        'name',
        'description',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    public function kos()
    {
        return $this->belongsTo(KosListing::class, 'kos_id');
    }
}