<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\KosListing;
use App\Models\User;
use App\Models\AdminCommission;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_owners' => User::where('role', 'owner')->count(),
            'total_tenants' => User::where('role', 'tenant')->count(),
            'total_kos' => KosListing::count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'total_commission' => AdminCommission::sum('commission_amount'),
            'pending_commission' => AdminCommission::where('status', 'pending')->sum('commission_amount'),
        ];

        $recentBookings = Booking::with(['tenant', 'kos'])
            ->latest()
            ->take(10)
            ->get();

        $recentKos = KosListing::with('owner')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard.index', compact('stats', 'recentBookings', 'recentKos'));
    }
}