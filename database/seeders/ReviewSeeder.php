<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run()
    {
        $completedBookings = Booking::where('status', 'completed')->get();

        $reviews = [
            [
                'rating' => 5,
                'review_text' => 'Kos yang sangat nyaman dan bersih! Lokasi strategis dekat dengan kampus, fasilitas lengkap, dan ibu kos yang ramah. Highly recommended untuk mahasiswa yang cari kos di area Kaliurang.',
                'cleanliness_rating' => 5,
                'facility_rating' => 5,
                'security_rating' => 5,
                'location_rating' => 5,
                'owner_rating' => 5,
            ],
            [
                'rating' => 5,
                'review_text' => 'Sangat puas tinggal disini. Kamarnya luas, AC dingin, dan WiFi cepat. Lingkungan juga aman karena ada CCTV dan keamanan 24 jam. Worth it dengan harganya!',
                'cleanliness_rating' => 5,
                'facility_rating' => 4,
                'security_rating' => 5,
                'location_rating' => 5,
                'owner_rating' => 5,
            ],
            [
                'rating' => 4,
                'review_text' => 'Kos bagus dengan fasilitas yang memadai. Hanya saja kadang air panas di kamar mandi agak lama panasnya. Overall tetap recommended!',
                'cleanliness_rating' => 4,
                'facility_rating' => 4,
                'security_rating' => 5,
                'location_rating' => 5,
                'owner_rating' => 4,
            ],
        ];

        foreach ($completedBookings as $index => $booking) {
            if (isset($reviews[$index])) {
                Review::create(array_merge($reviews[$index], [
                    'booking_id' => $booking->id,
                    'tenant_id' => $booking->tenant_id,
                    'kos_id' => $booking->kos_id,
                    'is_approved' => true,
                ]));
            }
        }
    }
}