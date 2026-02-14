<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class TMDBService
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.tmdb.api_key');
        $this->baseUrl = config('services.tmdb.base_url', 'https://api.themoviedb.org/3');
    }

    public function getMovie(int $tmdbId)
    {
        return Cache::remember("tmdb_movie_{$tmdbId}", 3600, function () use ($tmdbId) {
            $response = Http::get("{$this->baseUrl}/movie/{$tmdbId}", [
                'api_key' => $this->apiKey,
                'language' => 'en-US',
            ]);

            return $response->successful() ? $response->json() : null;
        });
    }

    public function searchMovies(string $query)
    {
        $response = Http::get("{$this->baseUrl}/search/movie", [
            'api_key' => $this->apiKey,
            'query' => $query,
        ]);

        return $response->successful() ? $response->json()['results'] : [];
    }

    public function getGenres()
    {
        return Cache::remember('tmdb_genres', 86400, function () {
            $response = Http::get("{$this->baseUrl}/genre/movie/list", [
                'api_key' => $this->apiKey,
            ]);

            return $response->successful() ? $response->json()['genres'] : [];
        });
    }

    public function transformMovieData(array $tmdbMovie): array
    {
        return [
            'title' => $tmdbMovie['title'] ?? '',
            'tmdb_id' => $tmdbMovie['id'],
            'overview' => $tmdbMovie['overview'] ?? '',
            'poster_path' => $tmdbMovie['poster_path'] ?? null,
            'backdrop_path' => $tmdbMovie['backdrop_path'] ?? null,
            'release_date' => $tmdbMovie['release_date'] ?? null,
            'rating' => $tmdbMovie['vote_average'] ?? 0,
        ];
    }
}
