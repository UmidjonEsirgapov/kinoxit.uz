<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Genre;

class MovieController extends Controller
{
    public function index()
    {
        $featuredMovies = Movie::featured()->with('genres')->limit(6)->get();
        $recentMovies = Movie::recent()->with('genres')->paginate(20);
        
        seo()->setTitle('Kinoxit - Watch Movies Online');
        
        return view('movies.index', compact('featuredMovies', 'recentMovies'));
    }

    public function show($slug)
    {
        $movie = Movie::where('slug', $slug)->with('genres')->firstOrFail();
        $movie->increment('views');
        
        $relatedMovies = Movie::whereHas('genres', function ($query) use ($movie) {
                $query->whereIn('genres.id', $movie->genres->pluck('id'));
            })
            ->where('id', '!=', $movie->id)
            ->limit(6)
            ->get();
        
        seo()
            ->setTitle($movie->title . ' - Kinoxit')
            ->setDescription(substr($movie->overview, 0, 160))
            ->addImages([$movie->poster_url]);
        
        return view('movies.show', compact('movie', 'relatedMovies'));
    }

    public function byGenre($slug)
    {
        $genre = Genre::where('slug', $slug)->firstOrFail();
        $movies = $genre->movies()->with('genres')->paginate(20);
        
        return view('movies.genre', compact('genre', 'movies'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $movies = Movie::where('title', 'LIKE', "%{$query}%")
            ->with('genres')
            ->paginate(20);
        
        return view('movies.search', compact('movies', 'query'));
    }
}
