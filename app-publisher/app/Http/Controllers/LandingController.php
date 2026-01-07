<?php

namespace App\Http\Controllers;

use App\Models\MobileApp;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $app = MobileApp::with('reviews')->firstOrFail();

        // Statistik dasar
        $downloads = $app->downloads_count;
        $reviewsCount = $app->reviews->count();
        $avgRating = $reviewsCount > 0
            ? round($app->reviews->avg('rating'), 1)
            : 0;

        // Rating bar (5 - 1)
        $ratingBars = [];
        for ($i = 5; $i >= 1; $i--) {
            $ratingBars[$i] = $app->reviews
                ->where('rating', $i)
                ->count();
        }

        // Ambil komentar terbaru (untuk card)
        $reviews = $app->reviews()
            ->latest()
            ->take(5)
            ->get();

        return view('landing', compact(
            'app',
            'downloads',
            'reviewsCount',
            'avgRating',
            'ratingBars',
            'reviews'
        ));
    }
}
