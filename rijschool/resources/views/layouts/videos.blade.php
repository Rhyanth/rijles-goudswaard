<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Leer Video’s</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 font-sans">

<header class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
        <a href="/" class="text-xl font-bold">Leer Video’s</a>
    </div>
</header>

<main class="max-w-7xl mx-auto px-6 py-12">
    <h1 class="text-3xl font-bold mb-6">Alle beschikbare video’s</h1>

    @if($videos->isEmpty())
        <p class="text-slate-600">Er zijn momenteel geen video’s beschikbaar.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($videos as $video)
                <div class="bg-white rounded-2xl shadow-md p-4">
                    <h3 class="text-lg font-semibold mb-2">{{ $video->title }}</h3>
                    @if($video->description)
                        <p class="text-slate-600 mb-2">{{ $video->description }}</p>
                    @endif

                    @php
                        preg_match('/(youtube\.com\/watch\?v=|youtu\.be\/)([^\&\?\/]+)/', $video->youtube_url, $matches);
                        $videoId = $matches[2] ?? null;
                        $embedUrl = $videoId ? "https://www.youtube.com/embed/{$videoId}" : '';
                    @endphp

                    @if($embedUrl)
                        <iframe width="100%" height="200" src="{{ $embedUrl }}" frameborder="0" allowfullscreen class="mb-2"></iframe>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</main>

<footer class="text-center py-6 text-sm text-slate-500">
    &copy; {{ date('Y') }} goudswaard — Alle rechten voorbehouden
</footer>

</body>
</html>
