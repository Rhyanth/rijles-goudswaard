@extends('layouts.layoutuser')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Leer Video's</h1>
            <p class="text-gray-600">Bekijk onze instructievideo's om je rijvaardigheden te verbeteren</p>
        </div>

        @if($videos->isEmpty())
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
                <p class="text-gray-600 text-lg">Er zijn momenteel geen video's beschikbaar.</p>
                <p class="text-gray-500 text-sm mt-2">Nieuwe video's worden binnenkort toegevoegd.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($videos as $video)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">

                        @php
                            // Haal YouTube video ID op uit de URL
                            preg_match('/(youtube\.com\/watch\?v=|youtu\.be\/)([^\&\?\/]+)/', $video->youtube_url, $matches);
                            $videoId = $matches[2] ?? null;
                            $embedUrl = $videoId ? "https://www.youtube.com/embed/{$videoId}" : '';
                        @endphp

                            <!-- Video embed -->
                        @if($embedUrl)
                            <div class="relative pb-[56.25%] h-0 overflow-hidden">
                                <iframe
                                    class="absolute top-0 left-0 w-full h-full"
                                    src="{{ $embedUrl }}"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen>
                                </iframe>
                            </div>
                        @else
                            <div class="bg-gray-200 h-48 flex items-center justify-center">
                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        @endif

                        <!-- Video info -->
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $video->title }}</h3>

                            @if($video->description)
                                <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                                    {{ $video->description }}
                                </p>
                            @endif

                            <!-- Bekijk op YouTube knop -->
                            <a href="{{ $video->youtube_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center text-teal-600 hover:text-teal-700 font-semibold text-sm transition-colors">
                                <svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                </svg>
                                Bekijk op YouTube
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Tips sectie -->
        <div class="mt-12 bg-gradient-to-r from-blue-50 to-teal-50 rounded-lg p-8 border border-blue-200">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">💡 Tip voor het beste leerresultaat</h3>
                    <p class="text-gray-700">
                        Kijk de video's rustig en herhaal ze indien nodig. Combineer het kijken van instructievideo's
                        met het oefenen van de routes voor het beste resultaat. Maak aantekeningen van belangrijke punten!
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
