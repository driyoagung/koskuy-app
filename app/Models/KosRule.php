<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KosRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'kos_id',
        'rule_description',
        'rule_type',
    ];

    public function kos()
    {
        return $this->belongsTo(KosListing::class, 'kos_id');
    }
}   