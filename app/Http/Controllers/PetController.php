<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Breed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PetController extends Controller
{
    public function index(Request $request)
{
    $query = Pet::with('breed');

    // Handle search
    if ($request->filled('q')) {
        $search = $request->input('q');
        $query->where('name', 'like', "%{$search}%")
              ->orWhereHas('breed', function ($q) use ($search) {
                  $q->where('name', 'like', "%{$search}%");
              });
    }

    $pets = $query->latest()->paginate(9)->withQueryString(); // Keep search query in pagination links

    return view('pets.index', compact('pets'));
}



    public function create()
    {
        $breeds = Breed::all();
        return view('pets.create', compact('breeds'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
            'gender' => 'required|in:Male,Female',
            'description' => 'required|string',
            'breed_id' => 'required|exists:breeds,id',
            'image_url' => 'nullable|url',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Handle uploaded file
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('pets', 'public');
            $data['image_url'] = 'storage/' . $path;
        }

        $data['is_available'] = $request->has('is_available') ? 1 : 0;

        Pet::create($data);

        return redirect()->route('pets.index')->with('success', 'Pet added successfully!');
    }

    public function show(Pet $pet)
    {
        $pet->load('breed','adoptions.adopter');
        return view('pets.show', compact('pet'));
    }

    public function edit(Pet $pet)
    {
        $breeds = Breed::all();
        return view('pets.edit', compact('pet','breeds'));
    }

    public function update(Request $request, Pet $pet)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
            'gender' => 'required|in:Male,Female',
            'description' => 'required|string',
            'breed_id' => 'required|exists:breeds,id',
            'image_url' => 'nullable|url',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Handle uploaded file
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('pets', 'public');
            $data['image_url'] = 'storage/' . $path;
        }

        $data['is_available'] = $request->has('is_available') ? 1 : 0;

        $pet->update($data);

        return redirect()->route('pets.index')->with('success', 'Pet updated successfully!');
    }

    public function destroy(Pet $pet)
    {
        $pet->delete();
        return redirect()->route('pets.index')->with('success', 'Pet deleted successfully!');
    }
}
