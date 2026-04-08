<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->validate(['place_id' => 'required|string|exists:places,id']);

        $reviews = Review::where('place_id', $request->place_id)
            ->with('user:id,name')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($r) {
                return [
                    'id' => $r->id,
                    'user_name' => $r->user->name,
                    'user_initial' => mb_strtoupper(mb_substr($r->user->name, 0, 1)),
                    'rating' => $r->rating,
                    'comment' => $r->comment,
                    'date' => $r->created_at->diffForHumans(),
                    'is_own' => auth()->id() === $r->user_id,
                ];
            });

        $avg = Review::where('place_id', $request->place_id)->avg('rating');
        $count = Review::where('place_id', $request->place_id)->count();

        return response()->json([
            'success' => true,
            'reviews' => $reviews,
            'avg_rating' => $avg ? round($avg, 1) : null,
            'count' => $count,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'place_id' => 'required|string|exists:places,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $existing = Review::where('user_id', $request->user()->id)
            ->where('place_id', $request->place_id)
            ->first();

        if ($existing) {
            $existing->update([
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);
            $review = $existing;
            $message = 'Review updated.';
        } else {
            $review = Review::create([
                'user_id' => $request->user()->id,
                'place_id' => $request->place_id,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);
            $message = 'Review added.';
        }

        return response()->json(['success' => true, 'message' => $message, 'review_id' => $review->id]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $request->validate(['review_id' => 'required|integer']);

        $review = Review::where('id', $request->review_id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$review) {
            return response()->json(['success' => false, 'message' => 'Review not found.'], 404);
        }

        $review->delete();

        return response()->json(['success' => true, 'message' => 'Review deleted.']);
    }
}
