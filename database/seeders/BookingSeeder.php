<?php

namespace Database\Seeders;

use App\Models\AdminCommission;
use App\Models\Booking;
use App\Models\KosListing;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run()
    {
        $tenants = User::where('role', 'tenant')->get();
        $kosListings = KosListing::all();
        $commissionPercentage = 10; // 10%

        $statuses = ['pending', 'confirmed', 'paid', 'active', 'completed'];

        foreach ($tenants as $index => $tenant) {
            $kos = $kosListings[$index % count($kosListings)];

            $totalAmount = $kos->price_per_month * 6; // 6 months
            $adminFee = ($totalAmount * $commissionPercentage) / 100;
            $ownerAmount = $totalAmount - $adminFee;

            $booking = Booking::create([
                'tenant_id' => $tenant->id,
                'kos_id' => $kos->id,
                'owner_id' => $kos->owner_id,
                'booking_code' => 'BK' . now()->format('Ymd') . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'start_date' => now()->addDays(30),
                'duration_months' => 6,
                'total_amount' => $totalAmount,
                'admin_fee' => $adminFee,
                'owner_amount' => $ownerAmount,
                'status' => $statuses[$index % count($statuses)],
                'payment_proof' => $index > 1 ? 'https://example.com/payment-proof.jpg' : null,
                'paid_at' => $index > 1 ? now() : null,
                'confirmed_by_owner_at' => $index > 0 ? now() : null,
            ]);

            // Create payment record
            if ($index > 1) {
                Payment::create([
                    'booking_id' => $booking->id,
                    'payment_method' => 'bank_transfer',
                    'amount' => $totalAmount,
                    'status' => 'success',
                    'payment_code' => 'PAY' . now()->format('YmdHis') . $index,
                    'paid_at' => now(),
                ]);
            }

            // Create admin commission
            if ($index > 1) {
                AdminCommission::create([
                    'booking_id' => $booking->id,
                    'commission_amount' => $adminFee,
                    'commission_percentage' => $commissionPercentage,
                    'calculated_at' => now(),
                    'status' => $index > 3 ? 'paid' : 'pending',
                    'paid_at' => $index > 3 ? now() : null,
                ]);
            }
        }
    }
}