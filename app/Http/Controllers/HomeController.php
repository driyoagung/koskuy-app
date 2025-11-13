<?php

namespace App\Http\Controllers;

use App\Models\KosListing;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get popular kos (highly rated and verified)
        $popularKos = KosListing::with(['images', 'reviews'])
            ->where('is_available', true)
            ->where('is_verified', true)
            ->withAvg('reviews', 'rating')
            ->orderBy('reviews_avg_rating', 'desc')
            ->take(6)
            ->get();

        // Get recent reviews
        $recentReviews = Review::with(['tenant', 'kos'])
            ->where('is_approved', true)
            ->latest()
            ->take(3)
            ->get();

        // Stats for homepage
        $stats = [
            'total_kos' => KosListing::where('is_verified', true)->count(),
            'total_cities' => KosListing::distinct('city')->count('city'),
            'total_users' => \App\Models\User::count(),
            'avg_rating' => Review::avg('rating') ?? 4.8,
        ];

        // Cities with most kos
        $popularCities = KosListing::select('city')
            ->selectRaw('COUNT(*) as kos_count')
            ->where('is_verified', true)
            ->groupBy('city')
            ->orderBy('kos_count', 'desc')
            ->take(8)
            ->get();

        return view('home', compact('popularKos', 'recentReviews', 'stats', 'popularCities'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function faq()
    {
        return view('faq');
    }

    public function terms()
    {
        return view('terms');
    }

    public function privacy()
    {
        return view('privacy');
    }
}