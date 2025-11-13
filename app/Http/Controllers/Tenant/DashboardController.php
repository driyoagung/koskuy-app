<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\KosListing;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Di method index DashboardController
    public function index()
    {
        $tenantId = auth()->id();

        $stats = [
            'total_bookings' => Booking::where('tenant_id', $tenantId)->count(),
            'active_bookings' => Booking::where('tenant_id', $tenantId)->where('status', 'active')->count(),
            'pending_bookings' => Booking::where('tenant_id', $tenantId)->where('status', 'pending')->count(),
            'total_spent' => Booking::where('tenant_id', $tenantId)->whereIn('status', ['paid', 'active', 'completed'])->sum('total_amount'),
        ];

        $currentBooking = Booking::with('kos')
            ->where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->first();

        $recentBookings = Booking::with('kos')
            ->where('tenant_id', $tenantId)
            ->latest()
            ->take(5)
            ->get();

        // Data untuk navbar
        $pendingBookingsCount = Booking::where('tenant_id', $tenantId)
            ->where('status', 'pending')
            ->count();

        return view('tenant.dashboard.index', compact('stats', 'currentBooking', 'recentBookings', 'pendingBookingsCount'));
    }
}