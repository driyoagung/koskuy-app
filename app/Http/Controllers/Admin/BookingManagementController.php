<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class BookingManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['tenant', 'kos', 'owner']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search) {
            $query->whereHas('tenant', function ($q) use ($request) {
                $q->where('full_name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            })->orWhere('booking_code', 'like', '%' . $request->search . '%');
        }

        $bookings = $query->latest()->paginate(10);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['tenant', 'kos', 'owner', 'payments', 'commission']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Booking $booking, Request $request)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,paid,active,completed,cancelled',
        ]);

        $booking->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Booking status updated successfully.');
    }

    public function updatePayment(Payment $payment, Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,success,failed',
            'payment_code' => 'nullable|string',
        ]);

        $data = [
            'payment_method' => $request->payment_method,
            'amount' => $request->amount,
            'status' => $request->status,
            'payment_code' => $request->payment_code,
        ];

        // Set paid_at timestamp jika status success
        if ($request->status === 'success' && !$payment->paid_at) {
            $data['paid_at'] = now();
        } elseif ($request->status !== 'success') {
            $data['paid_at'] = null;
        }

        $payment->update($data);

        return redirect()->back()->with('success', 'Payment information updated successfully.');
    }
}