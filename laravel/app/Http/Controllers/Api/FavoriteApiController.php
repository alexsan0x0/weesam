<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $favorites = $request->user()->favoritePlaces()->pluck('places.id');

        return response()->json(['success' => true, 'favorites' => $favorites]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate(['place_id' => 'required|string|exists:places,id']);

        $user = $request->user();
        if ($user->favoritePlaces()->where('places.id', $request->place_id)->exists()) {
            return response()->json(['success' => false, 'message' => 'This place is already in your favorites.']);
        }

        $user->favoritePlaces()->attach($request->place_id);

        return response()->json(['success' => true, 'message' => 'Added to favorites.']);
    }

    public function destroy(Request $request): JsonResponse
    {
        $request->validate(['place_id' => 'required|string|exists:places,id']);

        $request->user()->favoritePlaces()->detach($request->place_id);

        return response()->json(['success' => true, 'message' => 'Removed from favorites.']);
    }
}
