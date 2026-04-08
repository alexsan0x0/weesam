<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Place;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlaceApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $places = Place::search($request->query('search'), $request->query('category'))
            ->orderBy('name')
            ->get();

        // Attach average rating to each place
        $ratings = Review::select('place_id', DB::raw('AVG(rating) as avg_rating'), DB::raw('COUNT(*) as review_count'))
            ->groupBy('place_id')
            ->pluck('avg_rating', 'place_id');
        $counts = Review::select('place_id', DB::raw('COUNT(*) as review_count'))
            ->groupBy('place_id')
            ->pluck('review_count', 'place_id');

        $places->each(function ($place) use ($ratings, $counts) {
            $place->avg_rating = isset($ratings[$place->id]) ? round($ratings[$place->id], 1) : null;
            $place->review_count = $counts[$place->id] ?? 0;
        });

        return response()->json(['success' => true, 'places' => $places->values()]);
    }

    public function nearby(Request $request): JsonResponse
    {
        $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'radius' => 'nullable|numeric|min:1|max:500',
        ]);

        $lat = $request->input('lat');
        $lng = $request->input('lng');
        $radius = $request->input('radius', 100); // default 100 km

        // Haversine formula for distance in km
        $haversine = '(6371 * acos(cos(radians(?)) * cos(radians(lat)) * cos(radians(lng) - radians(?)) + sin(radians(?)) * sin(radians(lat))))';

        $places = Place::select('*')
            ->selectRaw("$haversine AS distance", [$lat, $lng, $lat])
            ->whereRaw("$haversine <= ?", [$lat, $lng, $lat, $radius])
            ->orderBy('distance')
            ->get();

        // Attach ratings
        $ratings = Review::select('place_id', DB::raw('AVG(rating) as avg_rating'))
            ->groupBy('place_id')
            ->pluck('avg_rating', 'place_id');

        $places->each(function ($place) use ($ratings) {
            $place->avg_rating = isset($ratings[$place->id]) ? round($ratings[$place->id], 1) : null;
            $place->distance = round($place->distance, 1);
        });

        return response()->json(['success' => true, 'places' => $places->values()]);
    }

    public function recommended(Request $request): JsonResponse
    {
        $user = $request->user();
        $preferences = $user ? ($user->preferences ?? []) : [];

        $query = Place::query();

        if (!empty($preferences)) {
            // Order by matching categories first
            $caseStatements = [];
            $bindings = [];
            foreach ($preferences as $pref) {
                $caseStatements[] = 'WHEN LOWER(category) = LOWER(?) THEN 1';
                $bindings[] = $pref;
            }
            $case = 'CASE ' . implode(' ', $caseStatements) . ' ELSE 0 END';
            $query->selectRaw('*, ' . $case . ' as pref_match', $bindings)
                  ->orderByDesc('pref_match');
        } else {
            $query->select('*');
        }

        // Also add ratings
        $places = $query->orderBy('name')->get();

        $ratings = Review::select('place_id', DB::raw('AVG(rating) as avg_rating'), DB::raw('COUNT(*) as review_count'))
            ->groupBy('place_id')
            ->get()
            ->keyBy('place_id');

        $places->each(function ($place) use ($ratings) {
            $r = $ratings->get($place->id);
            $place->avg_rating = $r ? round($r->avg_rating, 1) : null;
            $place->review_count = $r ? $r->review_count : 0;
        });

        // If user has preferences, put preferred categories first
        if (!empty($preferences)) {
            $preferred = $places->filter(fn($p) => in_array(strtolower($p->category), array_map('strtolower', $preferences)));
            $others = $places->filter(fn($p) => !in_array(strtolower($p->category), array_map('strtolower', $preferences)));
            $places = $preferred->merge($others);
        }

        return response()->json(['success' => true, 'places' => $places->values()]);
    }
}
