<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PreferenceApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'preferences' => $request->user()->preferences ?? [],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'preferences' => 'required|array',
            'preferences.*' => 'string|in:Historical,Nature,Religious,Adventure',
        ]);

        $request->user()->update(['preferences' => $request->preferences]);

        return response()->json([
            'success' => true,
            'message' => 'Preferences saved.',
            'preferences' => $request->user()->preferences,
        ]);
    }
}
