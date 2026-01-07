<?php

namespace App\Http\Controllers;

use App\Models\MobileApp;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RatingController extends Controller
{
    public function index(): View
    {
        $app = MobileApp::query()->firstOrFail();

        $reviews = Review::where('app_id', $app->id)
            ->latest()
            ->get();

        return view('ratings', [
            'app' => $app,
            'reviews' => $reviews,
            'avgRating' => round($app->averageRating(), 1),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $app = MobileApp::query()->firstOrFail();

        $validated['app_id'] = $app->id;

        Review::create($validated);

        return back()->with('success', 'Ulasan berhasil dikirim.');
    }
}
