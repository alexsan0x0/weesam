<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $places = Place::orderBy('name')->get();
        $featured = $places->take(6);

        return view('home', compact('places', 'featured'));
    }

    public function welcome()
    {
        return view('welcome-page');
    }
}
