@extends('layouts.layoutpublic')

@section('content')
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header sectie die de gebruiker verwelkomt en context geeft --}}
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Mijn Pakketten</h1>
                <p class="mt-2 text-gray-600">
                    Hier vind je al je gekochte pakketten en de bijbehorende routes om mee te oefenen
                </p>
            </div>

            {{-- Success message na aankoop --}}
            @if(session('success'))
                <div class="bg-gradient-to-r from-green-50 to-teal-50 border-l-4 border-teal-500 px-6 py-6 rounded-lg mb-8 shadow-md">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">✨ Aankoop Voltooid!</h3>
                            <p class="text-gray-700 leading-relaxed">{{ session('success') }}</p>
                            <div class="mt-4 pt-4 border-t border-teal-200">
                                <p class="text-sm text-gray-600">
                                    💡 <strong>Tip:</strong> Klik op een route hieronder om direct te beginnen met oefenen. Veel succes met je rijexamen!
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            {{-- Check of de gebruiker überhaupt pakketten heeft --}}
            @if($packages->count() > 0)
                {{-- Toon statistiek over het totaal aantal routes beschikbaar --}}
                <div class="bg-gradient-to-r from-teal-500 to-teal-600 rounded-lg shadow-md p-6 mb-8 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-teal-100 text-sm font-medium">Jouw leerbibliotheek</p>
                            <p class="text-3xl font-bold mt-1">
                                {{ $packages->count() }} {{ $packages->count() == 1 ? 'pakket' : 'pakketten' }}
                            </p>
                            <p class="text-teal-100 text-sm mt-2">
                                Totaal {{ $packages->sum(function($p) { return $p->routes->count(); }) }} routes beschikbaar
                            </p>
                        </div>
                        <div class="hidden sm:block">
                            <svg class="w-20 h-20 text-teal-400 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Loop door alle pakketten heen --}}
                <div class="space-y-6">
                    @foreach($packages as $package)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">

                            {{-- Package header met naam en aankoopdatum --}}
                            <div class="bg-gradient-to-r from-teal-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h2 class="text-xl font-bold text-gray-900">{{ $package->name }}</h2>
                                        @if($package->description)
                                            <p class="text-sm text-gray-600 mt-1">{{ $package->description }}</p>
                                        @endif
                                    </div>
                                    <div class="ml-4 flex-shrink-0 text-right">
                                        <span class="inline-block bg-teal-600 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                            {{ $package->routes->count() }} routes
                                        </span>
                                        <p class="text-xs text-gray-500 mt-2">
                                            Gekocht op {{ \Carbon\Carbon::parse($package->pivot->purchased_at)->format('d-m-Y') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Routes die bij dit pakket horen --}}
                            <div class="p-6">
                                @if($package->routes->count() > 0)
                                    <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center">
                                        <svg class="w-5 h-5 text-teal-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                        </svg>
                                        Beschikbare routes in dit pakket
                                    </h3>

                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                        @foreach($package->routes as $route)
                                            <a href="{{ route('routes.show', $route->id) }}"
                                               class="block p-4 border border-gray-200 rounded-lg hover:border-teal-500 hover:shadow-md transition-all duration-200 group">

                                                <div class="flex items-start justify-between mb-2">
                                                    <h4 class="font-semibold text-gray-900 group-hover:text-teal-600 transition-colors">
                                                        {{ $route->name }}
                                                    </h4>
                                                    <svg class="w-5 h-5 text-gray-400 group-hover:text-teal-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                    </svg>
                                                </div>

                                                <div class="space-y-1">
                                                    <p class="text-sm text-gray-600">
                                                        <span class="font-medium">Stad:</span> {{ $route->city }}
                                                    </p>
                                                    <p class="text-sm text-gray-600">
                                                        <span class="font-medium">Niveau:</span>
                                                        <span class="inline-block px-2 py-0.5 text-xs rounded-full
                                                            @if($route->difficulty === 'makkelijk') bg-green-100 text-green-800
                                                            @elseif($route->difficulty === 'gemiddeld') bg-yellow-100 text-yellow-800
                                                            @else bg-red-100 text-red-800
                                                            @endif">
                                                            {{ ucfirst($route->difficulty) }}
                                                        </span>
                                                    </p>
                                                </div>

                                                <div class="mt-3 text-sm text-teal-600 font-medium group-hover:underline">
                                                    Bekijk route →
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-8 text-gray-500">
                                        <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <p>Er zijn nog geen routes toegevoegd aan dit pakket.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

            @else
                {{-- Empty state wanneer de gebruiker nog geen pakketten heeft --}}
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <svg class="w-24 h-24 mx-auto text-gray-400 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>

                    <h2 class="text-2xl font-semibold text-gray-900 mb-3">
                        Je hebt nog geen pakketten
                    </h2>
                    <p class="text-gray-600 mb-8 max-w-md mx-auto">
                        Begin met leren door een pakket te kiezen dat bij jouw niveau past.
                        Elk pakket geeft je toegang tot meerdere oefenroutes.
                    </p>

                    <a href="{{ route('home') }}"
                       class="inline-block bg-teal-600 text-white font-semibold py-3 px-8 rounded-lg hover:bg-teal-700 transition-colors">
                        Bekijk Beschikbare Pakketten
                    </a>
                </div>
            @endif

        </div>
    </div>
@endsection

