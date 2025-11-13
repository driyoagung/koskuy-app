<?php

namespace Database\Seeders;

use App\Models\KosFacility;
use App\Models\KosImage;
use App\Models\KosListing;
use App\Models\KosRule;
use App\Models\User;
use Illuminate\Database\Seeder;

class KosListingSeeder extends Seeder
{
    public function run()
    {
        $owners = User::where('role', 'owner')->get();
        $admin = User::where('role', 'admin')->first();

        $kosData = [
            [
                'title' => 'Kos Melati Residence',
                'description' => 'Kos nyaman dengan fasilitas lengkap, dekat dengan kampus dan akses transportasi mudah. Lingkungan aman dengan keamanan 24 jam.',
                'address' => 'Jl. Kaliurang KM 5, Yogyakarta',
                'city' => 'Yogyakarta',                
                'price_per_month' => 850000,
                'room_size' => '3x4',
                'room_type' => 'putri',
                'bathroom_type' => 'dalam',
                'total_rooms' => 10,
                'available_rooms' => 3,
            ],
            [
                'title' => 'Kos Griya Asri',
                'description' => 'Kos modern dengan desain minimalis, lokasi strategis dekat dengan berbagai fasilitas umum dan area kampus.',
                'address' => 'Jl. Seturan Raya, Yogyakarta',
                'city' => 'Yogyakarta',               
                'price_per_month' => 750000,
                'room_size' => '3x3',
                'room_type' => 'campur',
                'bathroom_type' => 'dalam',
                'total_rooms' => 8,
                'available_rooms' => 5,
            ],
            [
                'title' => 'Kos Mahardika Premium',
                'description' => 'Kos premium dengan fasilitas bintang 5, termasuk gym, rooftop lounge, dan co-working space. Perfect untuk profesional muda.',
                'address' => 'Jl. Babarsari, Yogyakarta',
                'city' => 'Yogyakarta',               
                'price_per_month' => 1200000,
                'room_size' => '4x4',
                'room_type' => 'putra',
                'bathroom_type' => 'dalam',
                'total_rooms' => 6,
                'available_rooms' => 2,
            ],
        ];

        $facilities = [
            'room' => ['WiFi 50 Mbps', 'AC 3/4 PK', 'Kasur Spring Bed', 'Lemari 2 Pintu', 'Meja & Kursi Belajar', 'Listrik Token'],
            'shared' => ['Parkir Motor', 'Dapur Bersama', 'Ruang Tamu', 'CCTV 24 Jam', 'Laundry', 'Rooftop Lounge'],
        ];

        $rules = [
            'allowed' => ['Akses 24 jam', 'Tamu berkunjung maksimal jam 21.00', 'Boleh masak di dapur bersama'],
            'prohibited' => ['Tidak boleh membawa tamu lawan jenis', 'Dilarang membawa hewan peliharaan', 'Dilarang merokok di dalam kamar'],
        ];

        foreach ($kosData as $index => $data) {
            $kos = KosListing::create(array_merge($data, [
                'owner_id' => $owners[$index % count($owners)]->id,
                'is_verified' => true,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]));

            // Add facilities
            foreach ($facilities['room'] as $facility) {
                KosFacility::create([
                    'kos_id' => $kos->id,
                    'facility_type' => 'room',
                    'name' => $facility,
                    'is_available' => true,
                ]);
            }

            foreach ($facilities['shared'] as $facility) {
                KosFacility::create([
                    'kos_id' => $kos->id,
                    'facility_type' => 'shared',
                    'name' => $facility,
                    'is_available' => true,
                ]);
            }

            // Add images
            $images = [
                'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1554995207-c18c203602cb?w=800&h=600&fit=crop',
            ];

            foreach ($images as $imgIndex => $imageUrl) {
                KosImage::create([
                    'kos_id' => $kos->id,
                    'image_url' => $imageUrl,
                    'is_primary' => $imgIndex === 0,
                    'order_index' => $imgIndex,
                ]);
            }

            // Add rules
            foreach ($rules['allowed'] as $rule) {
                KosRule::create([
                    'kos_id' => $kos->id,
                    'rule_description' => $rule,
                    'rule_type' => 'allowed',
                ]);
            }

            foreach ($rules['prohibited'] as $rule) {
                KosRule::create([
                    'kos_id' => $kos->id,
                    'rule_description' => $rule,
                    'rule_type' => 'prohibited',
                ]);
            }
        }
    }
}