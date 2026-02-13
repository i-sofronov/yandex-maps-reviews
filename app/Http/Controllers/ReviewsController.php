<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class ReviewsController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $organization = $user->organization;

        if (!$organization) {
            return Inertia::render('reviews/index', [
                'reviews' => [],
                'pagination' => null,
            ]);
        }

        $reviews = $organization->reviews()
            ->orderBy('date', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('reviews/index', [
            'reviews' => $reviews->items(),
            'pagination' => [
                'current_page' => $reviews->currentPage(),
                'last_page' => $reviews->lastPage(),
                'per_page' => $reviews->perPage(),
                'total' => $reviews->total(),
                'links' => $reviews->linkCollection(),
            ],
        ]);
    }
}
