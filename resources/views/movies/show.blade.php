@extends('layouts.app')
@section('content')
<div class="min-h-screen">
    <div class="container mx-auto px-4 py-8">
        @if($movie->embed_url)
        <div class="relative w-full aspect-video bg-black rounded-lg overflow-hidden shadow-2xl mb-8">
            <iframe src="{{ $movie->embed_url }}" class="w-full h-full"
                    allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
        </div>
        @endif

        <div class="max-w-4xl flex gap-6">
            @if($movie->poster_url)
            <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}"
                 class="w-48 rounded-lg shadow-lg hidden md:block">
            @endif
            <div class="flex-1">
                <h1 class="text-4xl font-bold mb-4">{{ $movie->title }}</h1>
                <div class="flex flex-wrap gap-4 mb-4 text-gray-400">
                    <span>⭐ {{ $movie->rating }}</span>
                    @if($movie->release_date)
                    <span>📅 {{ $movie->release_date->format('Y') }}</span>
                    @endif
                    <span>👁 {{ number_format($movie->views) }} views</span>
                </div>
                @if($movie->genres->count())
                <div class="flex flex-wrap gap-2 mb-6">
                    @foreach($movie->genres as $genre)
                    <a href="{{ route('movies.genre', $genre->slug) }}" 
                       class="px-3 py-1 bg-gray-800 hover:bg-gray-700 rounded-full text-sm">
                        {{ $genre->name }}
                    </a>
                    @endforeach
                </div>
                @endif
                <p class="text-lg text-gray-300">{{ $movie->overview }}</p>
            </div>
        </div>

        @if($relatedMovies->count())
        <div class="mt-12">
            <h2 class="text-2xl font-bold mb-6">Related Movies</h2>
            <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
                @foreach($relatedMovies as $related)
                <a href="{{ route('movies.show', $related->slug) }}">
                    <img src="{{ $related->poster_url }}" alt="{{ $related->title }}"
                         class="w-full rounded-lg hover:scale-105 transition">
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
