<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Store a review for a product.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'reviewer_name' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $review = Review::create([
            'product_id' => $validated['product_id'],
            'user_id' => $request->user()?->id,
            'reviewer_name' => $validated['reviewer_name'],
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'is_approved' => true,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Review submitted successfully',
                'data' => $review,
            ], 201);
        }

        return redirect()->back()->with('success', 'Review submitted successfully');
    }

    /**
     * Delete a review.
     */
    public function destroy(Request $request, Review $review)
    {
        $review->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Review deleted successfully',
            ]);
        }

        return redirect()->back()->with('success', 'Review deleted successfully');
    }
}
