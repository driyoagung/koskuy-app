<?php

namespace App\Http\Controllers;

use App\Models\KosListing;
use Illuminate\Http\Request;

class PublicSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = KosListing::with(['images', 'facilities', 'reviews'])
            ->where('is_available', true)
            ->where('is_verified', true);

        // Filter by city
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        // Filter by room type
        if ($request->filled('room_type') && $request->room_type !== 'all') {
            $query->where('room_type', $request->room_type);
        }

        // Filter by bathroom type
        if ($request->filled('bathroom_type') && $request->bathroom_type !== 'all') {
            $query->where('bathroom_type', $request->bathroom_type);
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price_per_month', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price_per_month', '<=', $request->max_price);
        }

        // Search by title, address, city, or description
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                    ->orWhere('address', 'like', '%' . $searchTerm . '%')
                    ->orWhere('city', 'like', '%' . $searchTerm . '%')
                    ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        // Facility filters - PERBAIKAN UTAMA
        if ($request->filled('facilities') && is_array($request->facilities)) {
            $facilities = $request->facilities;
            $query->where(function ($q) use ($facilities) {
                foreach ($facilities as $facility) {
                    $q->whereHas('facilities', function ($subQuery) use ($facility) {
                        $subQuery->where('name', 'like', '%' . $facility . '%')
                            ->where('is_available', true);
                    });
                }
            });
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price_per_month', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price_per_month', 'desc');
                break;
            case 'rating':
                $query->withAvg('reviews', 'rating')
                    ->orderByDesc('reviews_avg_rating');
                break;
            case 'name':
                $query->orderBy('title', 'asc');
                break;
            default:
                $query->latest();
        }

        // DEBUGGING: Uncomment ini untuk lihat SQL query
        // dd($query->toSql(), $query->getBindings());

        // Pagination dengan append query parameters
        $kosListings = $query->paginate(12)->appends($request->except('page'));
        $totalCount = $kosListings->count();

        // Get filter counts for sidebar
        $cityCounts = KosListing::where('is_available', true)
            ->where('is_verified', true)
            ->select('city')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('city')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        $priceRanges = [
            '0-500000' => KosListing::where('is_available', true)
                ->where('is_verified', true)
                ->where('price_per_month', '<=', 500000)
                ->count(),
            '500000-1000000' => KosListing::where('is_available', true)
                ->where('is_verified', true)
                ->whereBetween('price_per_month', [500001, 1000000])
                ->count(),
            '1000000-2000000' => KosListing::where('is_available', true)
                ->where('is_verified', true)
                ->whereBetween('price_per_month', [1000001, 2000000])
                ->count(),
            '2000000+' => KosListing::where('is_available', true)
                ->where('is_verified', true)
                ->where('price_per_month', '>', 2000000)
                ->count(),
        ];

        return view('public.search', compact('kosListings', 'totalCount', 'cityCounts', 'priceRanges'));
    }

    public function show(KosListing $kos)
    {
        if (!$kos->is_available || !$kos->is_verified) {
            abort(404);
        }

        $kos->load(['owner', 'facilities', 'images', 'rules', 'reviews.tenant']);

        // Get similar kos in the same city
        $similarKos = KosListing::with(['images'])
            ->where('city', $kos->city)
            ->where('id', '!=', $kos->id)
            ->where('is_available', true)
            ->where('is_verified', true)
            ->inRandomOrder()
            ->limit(6)
            ->get();

        return view('public.kos-detail', compact('kos', 'similarKos'));
    }

    public function byCity($city)
    {
        $kosListings = KosListing::with(['images', 'facilities', 'reviews'])
            ->where('city', 'like', '%' . $city . '%')
            ->where('is_available', true)
            ->where('is_verified', true)
            ->latest()
            ->paginate(12);

        $totalCount = $kosListings->count();

        return view('public.city-kos', compact('kosListings', 'city', 'totalCount'));
    }
}