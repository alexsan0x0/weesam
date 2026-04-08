<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index(Request $request)
    {
        $selectedPlace = $request->query('place');
        $googleMapsApiKey = config('dalili.google_maps_api_key');

        return view('map', compact('selectedPlace', 'googleMapsApiKey'));
    }
}
