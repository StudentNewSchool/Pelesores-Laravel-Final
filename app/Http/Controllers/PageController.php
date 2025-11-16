<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;

class PageController extends Controller
{
    public function landing()
    {
        // show 6 available pets on landing
        $pets = Pet::where('is_available', true)->latest()->take(6)->get();
        return view('pages.landing', compact('pets'));
    }

    public function about()
    {
        return view('pages.about');
    }
}
