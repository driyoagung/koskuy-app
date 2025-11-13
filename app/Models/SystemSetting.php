<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'description',
        'updated_by',
    ];

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Helper method to get commission percentage
    public static function getCommissionPercentage()
    {
        $setting = self::where('key', 'admin_commission_percentage')->first();
        return $setting ? (float) $setting->value : 10.0; // default 10%
    }
}