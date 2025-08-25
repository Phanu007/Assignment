<?php

namespace App\Http\Controllers;
use App\Models\Movie;

use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        // FIX: Changed from all() to paginate() for performance with a large dataset.
        $movies = Movie::paginate(10);
        return view('movies.index', compact('movies'));
    }

    public function create()
    {
        return view('movies.create');
    }

    public function store(Request $request)
    {
        // FIX: Corrected validation field name from 'release_year' to 'release_date' to match the database schema.
        $request->validate([
            'title'=>'required|string|max:255',
            'director'=>'required|string|max:255',
            'release_date'=>'required|date',
            'price'=>'required|numeric|min:0',
        ]);

        Movie::create($request->all());
        return redirect()->route('movies.index')->with('success', 'Movie created successfully.');
    }

    public function edit($id)
    {
        $movie = Movie::findOrFail($id);
        return view('movies.edit', compact('movie'));
    }

    public function update(Request $request, $id)
    {
        $movie = Movie::findOrFail($id);
        // FIX: Corrected validation field name from 'release_year' to 'release_date' to match the database schema.
        $request->validate([
            'title'=>'required|string|max:255',
            'director'=>'required|string|max:255',
            'release_date'=>'required|date',
            'price'=>'required|numeric|min:0',
            
        ]);
        $movie->update($request->all());
        return redirect()->route('movies.index')->with('success', 'Movie updated successfully.');
    }

    public function show($id)
    {
        $movie = Movie::findOrFail($id);
        return view('movies.show', compact('movie'));
    }

    public function destroy($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->delete();
        return redirect()->route('movies.index')->with('success', 'Movie deleted successfully.');
    }
}