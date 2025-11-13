<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['booking.kos'])
            ->whereHas('booking', function ($query) {
                $query->where('tenant_id', auth()->id());
            })
            ->latest()
            ->paginate(10);

        return view('tenant.payments.index', compact('payments'));
    }

    public function create(Booking $booking)
    {
        if ($booking->tenant_id !== auth()->id()) {
            abort(403);
        }

        if ($booking->status !== 'pending') {
            return redirect()->back()->with('error', 'Invalid booking status for payment.');
        }

        return view('tenant.payments.create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        if ($booking->tenant_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'payment_method' => 'required|in:bank_transfer,credit_card,e_wallet',
            'payment_proof' => 'required|url',
        ]);

        // Create payment record
        Payment::create([
            'booking_id' => $booking->id,
            'payment_method' => $request->payment_method,
            'amount' => $booking->total_amount,
            'status' => 'pending',
            'payment_code' => 'PAY' . now()->format('YmdHis') . Str::random(4),
        ]);

        // Update booking with payment proof
        $booking->update([
            'payment_proof' => $request->payment_proof,
        ]);

        return redirect()->route('tenant.bookings.show', $booking)
            ->with('success', 'Payment submitted successfully. Waiting for confirmation.');
    }
}