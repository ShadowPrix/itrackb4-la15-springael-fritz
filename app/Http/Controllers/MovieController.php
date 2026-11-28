<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Gate;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $genreId = $request->query('genre_id');
        $available = $request->query('is_available');

        $sort = $request->query('sort', 'title');
        if (!in_array($sort, ['title', 'rating', 'year'])) {
            $sort = 'title';
        }

        $genres = Genre::all();

        $query = Movie::with('genre');

        if ($search) {
            $query = $query->where('title', 'like', "%{$search}%");
        }
        if ($genreId) {
            $query = $query->where('genre_id', $genreId);
        }
        if ($available !== null && $available !== '') {
            $query = $query->where('is_available', $available);
        }

        $movies = $query->orderBy($sort)->paginate(5)->withQueryString();

        return view('movies.index', compact('movies', 'genres', 'sort'));
    }

    public function create()
    {
        Gate::authorize('create', Movie::class);
        $genres = Genre::all();
        return view('movies.create', compact('genres'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Movie::class);
        $validated = $request->validate([
            'title' => 'required|max:100',
            'genre_id' => 'required|exists:genres,id',
            'rating' => 'required|numeric|min:0|max:10',
            'year' => 'required|integer|min:1900|max:2100',
        ]);

        Movie::create($validated);

        return redirect()->route('movies.index')->with('success', 'Movie added successfully.');
    }

    public function show(Movie $movie)
    {
        return view('movies.show', compact('movie'));
    }

    public function featured()
    {
        $movie = Movie::findOrFail(3);
        return view('movies.show', compact('movie'));
    }

    public function edit(Movie $movie)
    {
        Gate::authorize('update', $movie);
        $genres = Genre::all();
        return view('movies.edit', compact('movie', 'genres'));
    }

    public function update(Request $request, Movie $movie)
    {
        Gate::authorize('update', $movie);
        $validated = $request->validate([
            'title' => 'required|max:100',
            'genre_id' => 'required|exists:genres,id',
            'rating' => 'required|numeric|min:0|max:10',
            'year' => 'required|integer|min:1900|max:2100',
        ]);

        $movie->update($validated);

        Log::info('Movie saved', [
            'id' => $movie->id,
            'genre_id' => $movie->genre_id,
        ]);

        return redirect()->route('movies.index');
    }

    public function destroy(Movie $movie)
    {
        Gate::authorize('delete', $movie);
        abort_if($movie->genre->movies()->count() === 1, 403);

        $movie->delete();

        return redirect()->route('movies.index');
    }
}
