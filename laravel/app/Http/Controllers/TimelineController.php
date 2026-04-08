<?php

namespace App\Http\Controllers;

use App\Models\Place;

class TimelineController extends Controller
{
    public function index()
    {
        $places = Place::orderBy('year_established')->get();

        return view('timeline', compact('places'));
    }
}
