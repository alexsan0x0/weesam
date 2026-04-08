<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $favorites = $user->favoritePlaces()->orderBy('name')->get();

        return view('favorites', compact('favorites'));
    }
}
