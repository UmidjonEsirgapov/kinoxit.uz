@extends('layouts.admin')
@section('content')
<div class="max-w-4xl mx-auto py-8">
    <h2 class="text-2xl font-bold mb-6">Add Movie</h2>

    {{-- TMDB Search --}}
    <div class="mb-8 p-4 bg-gray-50 rounded-lg">
        <h3 class="font-semibold mb-3">Search TMDB</h3>
        <div class="flex gap-2">
            <input type="text" id="tmdb-search" placeholder="Search movie..."
                   class="flex-1 rounded border-gray-300">
            <button id="search-btn" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Search
            </button>
        </div>
        <div id="search-results" class="mt-4"></div>
    </div>

    {{-- Form --}}
    <form method="POST" action="{{ route('admin.movies.store') }}">
        @csrf
        <input type="hidden" name="tmdb_id" id="tmdb_id">
        <input type="hidden" name="poster_path" id="poster_path">
        <input type="hidden" name="backdrop_path" id="backdrop_path">
        
        <div class="space-y-4">
            <div>
                <label class="block font-medium">Title *</label>
                <input type="text" name="title" required class="mt-1 block w-full rounded border-gray-300">
            </div>
            <div>
                <label class="block font-medium">Overview</label>
                <textarea name="overview" rows="4" class="mt-1 block w-full rounded border-gray-300"></textarea>
            </div>
            <div>
                <label class="block font-medium">Embed URL (iframe) *</label>
                <input type="url" name="embed_url" required placeholder="https://mover.uz/video/embed/..."
                       class="mt-1 block w-full rounded border-gray-300">
            </div>
            <div>
                <label class="block font-medium">Genres</label>
                <select name="genres[]" multiple class="mt-1 block w-full rounded border-gray-300">
                    @foreach($genres as $genre)
                    <option value="{{ $genre->id }}">{{ $genre->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center">
                <input type="checkbox" name="is_featured" value="1" class="rounded">
                <label class="ml-2">Featured Movie</label>
            </div>
        </div>
        <button type="submit" class="mt-6 px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Create Movie
        </button>
    </form>
</div>

<script>
document.getElementById('search-btn').addEventListener('click', async () => {
    const query = document.getElementById('tmdb-search').value;
    const res = await fetch(`/admin/tmdb/search?q=${encodeURIComponent(query)}`);
    const results = await res.json();
    document.getElementById('search-results').innerHTML = results.map(m => `
        <div class="flex gap-4 p-3 bg-white rounded border mb-2 cursor-pointer hover:bg-gray-50"
             onclick="selectMovie(${m.id})">
            <img src="https://image.tmdb.org/t/p/w92${m.poster_path}" class="w-16 rounded">
            <div><h4 class="font-semibold">${m.title}</h4><p class="text-sm text-gray-600">${m.release_date||'N/A'}</p></div>
        </div>
    `).join('');
});

async function selectMovie(tmdbId) {
    const res = await fetch(`/admin/tmdb/fetch?tmdb_id=${tmdbId}`);
    const movie = await res.json();
    document.querySelector('[name="title"]').value = movie.title;
    document.querySelector('[name="overview"]').value = movie.overview||'';
    document.getElementById('tmdb_id').value = movie.tmdb_id;
    document.getElementById('poster_path').value = movie.poster_path||'';
    document.getElementById('backdrop_path').value = movie.backdrop_path||'';
}
</script>
@endsection
