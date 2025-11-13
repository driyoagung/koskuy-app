<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\KosListing;
use Illuminate\Http\Request;

class KosDetailController extends Controller
{
    public function show(KosListing $kos)
    {
        if (!$kos->is_available || !$kos->is_verified) {
            abort(404);
        }

        $kos->load(['owner', 'facilities', 'images', 'rules', 'reviews.tenant']);

        $similarKos = KosListing::with(['images'])
            ->where('city', $kos->city)
            ->where('id', '!=', $kos->id)
            ->where('is_available', true)
            ->where('is_verified', true)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('shared.kos.detail', compact('kos', 'similarKos'));
    }
}