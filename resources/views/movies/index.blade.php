@extends('layouts.app')
@section('content')
<div class="min-h-screen">
    @if($featuredMovies->count())
    <div class="relative h-[70vh] mb-8">
        <img src="{{ $featuredMovies[0]->backdrop_url }}" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/50"></div>
        <div class="relative container mx-auto px-4 h-full flex items-end pb-16">
            <div class="max-w-2xl">
                <h1 class="text-5xl font-bold mb-4">{{ $featuredMovies[0]->title }}</h1>
                <p class="text-lg mb-6">{{ Str::limit($featuredMovies[0]->overview, 200) }}</p>
                <a href="{{ route('movies.show', $featuredMovies[0]->slug) }}" 
                   class="inline-block px-8 py-3 bg-red-600 hover:bg-red-700 rounded-lg font-semibold">
                    ▶ Watch Now
                </a>
            </div>
        </div>
    </div>
    @endif

    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl font-bold mb-6">Recent Movies</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach($recentMovies as $movie)
            <a href="{{ route('movies.show', $movie->slug) }}" class="group">
                <div class="relative aspect-[2/3] rounded-lg overflow-hidden bg-gray-800">
                    @if($movie->poster_url)
                    <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition">
                    @endif
                </div>
                <h3 class="mt-2 font-medium line-clamp-1">{{ $movie->title }}</h3>
            </a>
            @endforeach
        </div>
        <div class="mt-8">{{ $recentMovies->links() }}</div>
    </div>
</div>
@endsection
