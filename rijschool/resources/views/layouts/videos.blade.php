@extends('layouts.layoutuser')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Leer Video's</h1>
        <p class="text-gray-600">Bekijk onze instructievideo's om je rijvaardigheden te verbeteren</p>
    </div>

    @if($videos->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <p class="text-gray-600 text-lg">Er zijn momenteel geen video's beschikbaar.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($videos as $video)
                @php
                    // Probeer het YouTube video ID te halen
                    $videoId = null;
                    if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^\&\?\/]+)/', $video->youtube_url, $matches)) {
                        $videoId = $matches[1];
                    }
                    $embedUrl = $videoId ? "https://www.youtube.com/embed/{$videoId}" : '';
                @endphp

                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    @if($embedUrl)
                        <!-- YouTube iframe in vaste grootte -->
                        <div class="w-full h-48 bg-black">
                            <iframe 
                                width="100%" 
                                height="100%" 
                                src="{{ $embedUrl }}" 
                                title="{{ $video->title }}" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                            </iframe>
                        </div>
                    @else
                        <div class="bg-gray-200 h-48 flex items-center justify-center">
                            <p class="text-gray-500">Geen video beschikbaar</p>
                        </div>
                    @endif

                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $video->title }}</h3>
                        @if($video->description)
                            <p class="text-gray-600 text-sm">{{ $video->description }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
