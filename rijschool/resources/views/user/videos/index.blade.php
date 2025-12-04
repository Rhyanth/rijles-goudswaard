@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <h1 class="text-4xl font-extrabold mb-12 text-center">📹 Bekijk Onze Video's</h1>

    @if($videos->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($videos as $video)
                <div class="bg-white shadow-lg rounded-3xl overflow-hidden hover:shadow-2xl transition duration-300">
                    
                    {{-- Embedded video --}}
                    @php
                        $embedUrl = $video->url;

                        if (strpos($video->url, 'youtube.com') !== false) {
                            parse_str(parse_url($video->url, PHP_URL_QUERY), $query);
                            $videoId = $query['v'] ?? null;
                            if ($videoId) {
                                $embedUrl = "https://www.youtube.com/embed/{$videoId}";
                            }
                        } elseif (strpos($video->url, 'youtu.be') !== false) {
                            $path = parse_url($video->url, PHP_URL_PATH);
                            $videoId = trim($path, '/');
                            $embedUrl = "https://www.youtube.com/embed/{$videoId}";
                        }
                    @endphp

                    <div class="w-full bg-black" style="height: 250px;">
                        <iframe class="w-full h-full"
                            src="{{ $embedUrl }}"
                            title="{{ $video->title }}"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                        </iframe>
                    </div>

                    {{-- Title & Description --}}
                    <div class="p-4 bg-white">
                        <h2 class="text-xl font-bold mb-2 text-gray-900">
                            {{ $video->title }}
                        </h2>

                        @if($video->route)
                            <span class="inline-block bg-blue-100 text-blue-800 text-sm font-semibold px-3 py-1 rounded-full mb-2">
                                📍 {{ $video->route->name }}
                            </span>
                        @endif

                        @if($video->description)
                            <p class="text-gray-700 text-sm leading-relaxed">
                                {{ $video->description }}
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-12 flex justify-center">
            {{ $videos->links() }}
        </div>
    @else
        <p class="text-center text-gray-500 text-lg">Er zijn nog geen video's beschikbaar.</p>
    @endif
</div>
@endsection