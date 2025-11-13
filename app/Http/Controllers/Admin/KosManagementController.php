<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KosListing;
use Illuminate\Http\Request;

class KosManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = KosListing::with(['owner', 'verifier']);

        if ($request->has('city') && $request->city) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->has('verified') && $request->verified !== '') {
            $query->where('is_verified', $request->verified);
        }

        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('address', 'like', '%' . $request->search . '%');
        }

        $kosListings = $query->latest()->paginate(10);

        return view('admin.kos.index', compact('kosListings'));
    }

    public function show(KosListing $kos)
    {
        $kos->load(['owner', 'facilities', 'images', 'rules', 'reviews']);
        

        return view('admin.kos.show', compact('kos'));
    }

    public function verify(KosListing $kos)
    {
        $kos->update([
            'is_verified' => true,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Kos verified successfully.');
    }

    public function unverify(KosListing $kos)
    {
        $kos->update([
            'is_verified' => false,
            'verified_by' => null,
            'verified_at' => null,
        ]);

        return redirect()->back()->with('success', 'Kos unverified successfully.');
    }

    public function destroy(KosListing $kos)
    {
        $kos->delete();

        return redirect()->route('admin.kos.index')->with('success', 'Kos deleted successfully.');
    }
}