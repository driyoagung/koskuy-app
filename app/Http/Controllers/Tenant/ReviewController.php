<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with('kos')
            ->where('tenant_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('tenant.reviews.index', compact('reviews'));
    }

    public function create(Booking $booking)
    {
        if ($booking->tenant_id !== auth()->id()) {
            abort(403);
        }

        if ($booking->status !== 'completed') {
            return redirect()->back()->with('error', 'You can only review completed bookings.');
        }

        // Check if review already exists
        if (Review::where('booking_id', $booking->id)->exists()) {
            return redirect()->back()->with('error', 'You have already reviewed this booking.');
        }

        return view('tenant.reviews.create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        if ($booking->tenant_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'nullable|string|max:1000',
            'cleanliness_rating' => 'required|integer|min:1|max:5',
            'facility_rating' => 'required|integer|min:1|max:5',
            'security_rating' => 'required|integer|min:1|max:5',
            'location_rating' => 'required|integer|min:1|max:5',
            'owner_rating' => 'required|integer|min:1|max:5',
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'tenant_id' => auth()->id(),
            'kos_id' => $booking->kos_id,
            'rating' => $request->rating,
            'review_text' => $request->review_text,
            'cleanliness_rating' => $request->cleanliness_rating,
            'facility_rating' => $request->facility_rating,
            'security_rating' => $request->security_rating,
            'location_rating' => $request->location_rating,
            'owner_rating' => $request->owner_rating,
            'is_approved' => true,
        ]);

        return redirect()->route('tenant.reviews.index')
            ->with('success', 'Review submitted successfully.');
    }
}