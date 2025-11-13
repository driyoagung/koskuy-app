<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\KosListing;
use App\Models\Review;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $ownerId = auth()->id();

        $stats = [
            'total_kos' => KosListing::where('owner_id', $ownerId)->count(),
            'total_bookings' => Booking::where('owner_id', $ownerId)->count(),
            'pending_bookings' => Booking::where('owner_id', $ownerId)->where('status', 'pending')->count(),
            'active_bookings' => Booking::where('owner_id', $ownerId)->where('status', 'active')->count(),
            'total_earnings' => Booking::where('owner_id', $ownerId)->where('status', 'active')->sum('owner_amount'),
        ];

        $recentBookings = Booking::with(['tenant', 'kos'])
            ->where('owner_id', $ownerId)
            ->latest()
            ->take(10)
            ->get();

        $recentReviews = Review::with(['tenant', 'kos'])
            ->whereHas('kos', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })
            ->latest()
            ->take(5)
            ->get();

        return view('owner.dashboard.index', compact('stats', 'recentBookings', 'recentReviews'));
    }
}