<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminCommission;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    public function index(Request $request)
    {
        $query = AdminCommission::with(['booking.kos', 'booking.tenant']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $commissions = $query->latest()->paginate(10);

        $totalCommission = AdminCommission::sum('commission_amount');
        $pendingCommission = AdminCommission::where('status', 'pending')->sum('commission_amount');
        $paidCommission = AdminCommission::where('status', 'paid')->sum('commission_amount');

        return view('admin.commissions.index', compact('commissions', 'totalCommission', 'pendingCommission', 'paidCommission'));
    }

    public function history()
    {
        $commissions = AdminCommission::with(['booking.kos', 'booking.tenant'])
            ->where('status', 'paid')
            ->latest()
            ->paginate(10);

        return view('admin.commissions.history', compact('commissions'));
    }

    public function markAsPaid(AdminCommission $commission)
    {
        $commission->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Commission marked as paid successfully.');
    }

    public function markMultipleAsPaid(Request $request)
    {

        $request->validate([
            'commission_ids' => 'required|array',
            'commission_ids.*' => 'exists:admin_commissions,id',
        ]);


        AdminCommission::whereIn('id', $request->commission_ids)
            ->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

        return redirect()->back()->with('success', 'Selected commissions marked as paid successfully.');
    }
}