<!doctype html>
<html lang="nl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Video beheer — Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-900 font-sans">

    <header class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <span class="text-xl font-bold">Video Admin</span>
            </a>

            <nav class="flex items-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-blue-900 hover:underline">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-slate-600 hover:text-red-600 transition">
                            Uitloggen
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-blue-900 hover:underline">
                        Inloggen
                    </a>
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center px-3 py-2 rounded-lg border border-blue-900 text-blue-900 text-sm font-medium 
                               hover:bg-blue-900 hover:text-white transition duration-300">
                        Registreren
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-12">

        <h1 class="text-3xl font-bold mb-6">YouTube Video’s Beheren</h1>

        {{-- Formulier voor toevoegen/bewerken --}}
        <section class="mb-12">
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ isset($video) ? route('videos.update', $video) : route('videos.store') }}" 
                  method="POST" 
                  class="bg-white p-6 rounded-2xl shadow-md">
                @csrf
                @if(isset($video))
                    @method('PUT')
                @endif

                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Titel</label>
                    <input type="text" name="title" id="title" 
                           value="{{ old('title', $video->title ?? '') }}"
                           class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-900" required>
                </div>

                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Beschrijving</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-900">{{ old('description', $video->description ?? '') }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="youtube_url" class="block text-sm font-medium text-slate-700 mb-1">YouTube URL</label>
                    <input type="url" name="youtube_url" id="youtube_url" 
                           value="{{ old('youtube_url', $video->youtube_url ?? '') }}"
                           class="w-full border border-slate-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-900" required>
                </div>

                <button type="submit"
                    class="bg-blue-900 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    {{ isset($video) ? 'Bijwerken' : 'Video Toevoegen' }}
                </button>

                @if(isset($video))
                    <a href="{{ route('videos.index') }}" class="ml-4 text-sm text-slate-700 hover:underline">Annuleren</a>
                @endif
            </form>
        </section>

        {{-- Overzicht van video’s --}}
        <section>
            <h2 class="text-2xl font-semibold mb-4">Toegevoegde Video’s</h2>

            @if($videos->isEmpty())
                <p class="text-slate-600">Er zijn nog geen video’s toegevoegd.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($videos as $videoItem)
                        <div class="bg-white rounded-2xl shadow-md p-4">
                            <h3 class="text-lg font-semibold mb-2">{{ $videoItem->title }}</h3>
                            @if($videoItem->description)
                                <p class="text-slate-600 mb-2">{{ $videoItem->description }}</p>
                            @endif

                            {{-- YouTube embed --}}
                            @php
                                preg_match('/(youtube\.com\/watch\?v=|youtu\.be\/)([^\&\?\/]+)/', $videoItem->youtube_url, $matches);
                                $videoId = $matches[2] ?? null;
                                $embedUrl = $videoId ? "https://www.youtube.com/embed/{$videoId}" : '';
                            @endphp

                            @if($embedUrl)
                                <div class="mb-2">
                                    <iframe width="100%" height="200" src="{{ $embedUrl }}" frameborder="0" allowfullscreen></iframe>
                                </div>
                            @endif

                            <div class="flex gap-2 mt-2">
                                {{-- Bewerken knop blauw/wit --}}
                                <a href="{{ route('videos.edit', $videoItem) }}"
                                   class="bg-blue-900 text-white px-3 py-1 rounded-lg hover:bg-blue-700 transition text-sm">
                                   Bewerken
                                </a>

                                {{-- Verwijderen knop rood/wit --}}
                                <form action="{{ route('videos.destroy', $videoItem) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-500 transition text-sm">
                                        Verwijderen
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

    </main>

    <footer class="text-center py-6 text-sm text-slate-500">
        &copy; {{ date('Y') }} goudswaard — Alle rechten voorbehouden
    </footer>

</body>

</html>
