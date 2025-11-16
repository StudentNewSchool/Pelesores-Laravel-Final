<?php

namespace App\Http\Controllers;

use App\Models\Breed;

class BreedController extends Controller
{
    public function index()
    {
        $breeds = Breed::withCount('pets')->get();
        return view('breeds.index', compact('breeds'));
    }
}
