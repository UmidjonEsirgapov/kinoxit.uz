<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Genre;
use App\Services\TMDBService;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    protected $tmdb;

    public function __construct(TMDBService $tmdb)
    {
        $this->middleware('auth');
        $this->tmdb = $tmdb;
    }

    public function index()
    {
        $movies = Movie::with('genres')->latest()->paginate(20);
        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        $genres = Genre::all();
        return view('admin.movies.create', compact('genres'));
    }

    public function searchTMDB(Request $request)
    {
        $query = $request->get('q');
        $results = $this->tmdb->searchMovies($query);
        return response()->json($results);
    }

    public function fetchFromTMDB(Request $request)
    {
        $tmdbId = $request->get('tmdb_id');
        $movieData = $this->tmdb->getMovie($tmdbId);
        
        if (!$movieData) {
            return response()->json(['error' => 'Movie not found'], 404);
        }

        $transformed = $this->tmdb->transformMovieData($movieData);
        return response()->json($transformed);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'tmdb_id' => 'required|integer|unique:movies,tmdb_id',
            'overview' => 'nullable|string',
            'poster_path' => 'nullable|string',
            'backdrop_path' => 'nullable|string',
            'release_date' => 'nullable|date',
            'rating' => 'nullable|numeric|min:0|max:10',
            'embed_url' => 'nullable|url',
            'is_featured' => 'boolean',
            'genres' => 'array',
        ]);

        $movie = Movie::create($validated);
        
        if (!empty($validated['genres'])) {
            $movie->genres()->sync($validated['genres']);
        }

        return redirect()->route('admin.movies.edit', $movie)
            ->with('success', 'Movie added successfully!');
    }

    public function edit(Movie $movie)
    {
        $movie->load('genres');
        $genres = Genre::all();
        return view('admin.movies.edit', compact('movie', 'genres'));
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'overview' => 'nullable|string',
            'embed_url' => 'nullable|url',
            'is_featured' => 'boolean',
            'genres' => 'array',
        ]);

        $movie->update($validated);
        
        if (isset($validated['genres'])) {
            $movie->genres()->sync($validated['genres']);
        }

        return back()->with('success', 'Movie updated!');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();
        return redirect()->route('admin.movies.index')->with('success', 'Movie deleted!');
    }
}
