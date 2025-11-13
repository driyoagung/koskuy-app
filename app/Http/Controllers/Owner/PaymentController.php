<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['tenant', 'kos'])
            ->where('owner_id', auth()->id())
            ->whereIn('status', ['paid', 'active', 'completed']);

        if ($request->has('month') && $request->month) {
            $query->whereMonth('paid_at', $request->month);
        }

        if ($request->has('year') && $request->year) {
            $query->whereYear('paid_at', $request->year);
        }

        $payments = $query->latest()->paginate(10);

        $totalEarnings = Booking::where('owner_id', auth()->id())
            ->whereIn('status', ['paid', 'active', 'completed'])
            ->sum('owner_amount');

        return view('owner.payments.index', compact('payments', 'totalEarnings'));
    }
}