<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $lang = session('lang', 'en');
        $user = null;

        if (Auth::check()) {
            $u = Auth::user();
            $user = [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'role' => $u->role,
            ];
        }

        return response()->json([
            'success' => true,
            'loggedIn' => Auth::check(),
            'isAdmin' => Auth::check() && Auth::user()->isAdmin(),
            'user' => $user,
            'lang' => $lang,
            'config' => [
                'googleMapsApiKey' => config('dalili.google_maps_api_key'),
                'siteName' => config('dalili.site_name'),
            ],
        ]);
    }

    public function setLang(Request $request): JsonResponse
    {
        $lang = $request->input('lang') === 'ar' ? 'ar' : 'en';
        session(['lang' => $lang]);

        return response()->json(['success' => true, 'lang' => $lang]);
    }
}
