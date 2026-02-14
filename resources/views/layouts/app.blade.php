<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {!! SEO::generate() !!}
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-white">
    <nav class="bg-gray-900/95 backdrop-blur border-b border-gray-800 sticky top-0 z-50">
        <div class="container mx-auto px-4 h-16 flex items-center justify-between">
            <a href="/" class="text-2xl font-bold text-red-600">KINOXIT</a>
            <div class="flex gap-6">
                <a href="/" class="hover:text-red-600">Home</a>
                <a href="/search" class="hover:text-red-600">Search</a>
                @auth
                <a href="/admin/dashboard" class="hover:text-red-600">Admin</a>
                @endauth
            </div>
        </div>
    </nav>
    <main>@yield('content')</main>
    <footer class="bg-gray-950 border-t border-gray-800 py-8 mt-16 text-center text-gray-400">
        &copy; {{ date('Y') }} Kinoxit.uz
    </footer>
</body>
</html>
