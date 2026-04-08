<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatApiController extends Controller
{
    public function chat(Request $request, GeminiService $gemini): JsonResponse
    {
        $request->validate(['message' => 'required|string|max:2000']);

        $response = $gemini->chat($request->input('message'));

        if ($response) {
            return response()->json(['success' => true, 'response' => $response]);
        }

        return response()->json(['success' => false, 'message' => 'Could not generate a response. Please try again.']);
    }
}
