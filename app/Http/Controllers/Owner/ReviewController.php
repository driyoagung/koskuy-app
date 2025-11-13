<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['tenant', 'kos'])
            ->whereHas('kos', function ($query) {
                $query->where('owner_id', auth()->id());
            })
            ->latest()
            ->paginate(10);

        $averageRating = Review::whereHas('kos', function ($query) {
            $query->where('owner_id', auth()->id());
        })
            ->avg('rating');

        return view('owner.reviews.index', compact('reviews', 'averageRating'));
    }
}