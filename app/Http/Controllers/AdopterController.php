<?php

namespace App\Http\Controllers;

use App\Models\Adopter;

class AdopterController extends Controller
{
    public function index()
    {
        $adopters = Adopter::with('adoptions.pet')->paginate(12);
        return view('adopters.index', compact('adopters'));
    }
}
