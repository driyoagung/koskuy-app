<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run()
    {
        $admin = User::where('role', 'admin')->first();

        $settings = [
            [
                'key' => 'admin_commission_percentage',
                'value' => '10',
                'description' => 'Persentase komisi admin dari setiap transaksi booking',
            ],
            [
                'key' => 'min_booking_duration',
                'value' => '1',
                'description' => 'Durasi minimal booking (dalam bulan)',
            ],
            [
                'key' => 'max_booking_duration',
                'value' => '12',
                'description' => 'Durasi maksimal booking (dalam bulan)',
            ],
            [
                'key' => 'auto_verify_kos',
                'value' => 'false',
                'description' => 'Apakah kos otomatis terverifikasi setelah dibuat',
            ],
        ];

        foreach ($settings as $setting) {
            SystemSetting::create([
                'key' => $setting['key'],
                'value' => $setting['value'],
                'description' => $setting['description'],
                'updated_by' => $admin->id,
            ]);
        }
    }
}