<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['tenant', 'kos'])
            ->where('owner_id', auth()->id());

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->paginate(10);

        return view('owner.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        if ($booking->owner_id !== auth()->id()) {
            abort(403);
        }

        $booking->load(['tenant', 'kos', 'payments']);
        return view('owner.bookings.show', compact('booking'));
    }

    public function confirm(Booking $booking)
    {
        if ($booking->owner_id !== auth()->id()) {
            abort(403);
        }

        $booking->update([
            'status' => 'confirmed',
            'confirmed_by_owner_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Booking confirmed successfully.');
    }

    public function cancel(Booking $booking)
    {
        if ($booking->owner_id !== auth()->id()) {
            abort(403);
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Booking cancelled successfully.');
    }

    public function markAsActive(Booking $booking)
    {
        if ($booking->owner_id !== auth()->id()) {
            abort(403);
        }

        $booking->update(['status' => 'active']);

        return redirect()->back()->with('success', 'Booking marked as active.');
    }

    public function markAsCompleted(Booking $booking)
    {
        if ($booking->owner_id !== auth()->id()) {
            abort(403);
        }

        $booking->update(['status' => 'completed']);

        return redirect()->back()->with('success', 'Booking marked as completed.');
    }
}