<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\KosListing;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['kos', 'owner'])
            ->where('tenant_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('tenant.bookings.index', compact('bookings'));
    }

    public function create(KosListing $kos)
    {
        if (!$kos->is_available || !$kos->is_verified) {
            abort(404);
        }

        return view('tenant.bookings.create', compact('kos'));
    }

    public function store(Request $request, KosListing $kos)
    {
        if (!$kos->is_available || !$kos->is_verified) {
            abort(404);
        }

        $request->validate([
            'start_date' => 'required|date|after:today',
            'duration_months' => 'required|integer|min:1|max:12',
        ]);

        $commissionPercentage = SystemSetting::getCommissionPercentage();
        $totalAmount = $kos->price_per_month * $request->duration_months;
        $adminFee = ($totalAmount * $commissionPercentage) / 100;
        $ownerAmount = $totalAmount - $adminFee;

        $booking = Booking::create([
            'tenant_id' => auth()->id(),
            'kos_id' => $kos->id,
            'owner_id' => $kos->owner_id,
            'booking_code' => 'BK' . now()->format('YmdHis') . Str::random(4),
            'start_date' => $request->start_date,
            'duration_months' => $request->duration_months,
            'total_amount' => $totalAmount,
            'admin_fee' => $adminFee,
            'owner_amount' => $ownerAmount,
            'status' => 'pending',
        ]);

        return redirect()->route('tenant.bookings.show', $booking)
            ->with('success', 'Booking created successfully. Please complete the payment.');
    }

    public function show(Booking $booking)
    {
        if ($booking->tenant_id !== auth()->id()) {
            abort(403);
        }

        $booking->load(['kos', 'owner', 'payments']);
        return view('tenant.bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        if ($booking->tenant_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return redirect()->back()->with('error', 'Cannot cancel booking in current status.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Booking cancelled successfully.');
    }
}