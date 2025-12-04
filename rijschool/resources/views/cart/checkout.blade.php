@extends('layouts.layoutpublic')

@section('content')
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header met bevestigingstekst -->
            <div class="mb-8 text-center">
                <h1 class="text-3xl font-bold text-gray-900">Bevestig je bestelling</h1>
                <p class="mt-2 text-gray-600">Controleer je geselecteerde pakketten voordat je de aankoop voltooit</p>
            </div>

            <!-- Gebruikersinformatie card -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Account informatie
                </h2>
                <div class="bg-gray-50 rounded p-4">
                    <p class="text-sm text-gray-600">Ingelogd als:</p>
                    <p class="font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                    <p class="text-sm text-gray-600 mt-1">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <!-- Bestelling overzicht -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
                <div class="bg-teal-600 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white">Je bestelling</h2>
                </div>

                <div class="divide-y divide-gray-200">
                    @foreach($packages as $package)
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $package->name }}</h3>
                                    <p class="text-sm text-gray-600 mt-1">{{ $package->description }}</p>

                                    <!-- Toon de routes die bij dit pakket horen -->
                                    <div class="mt-3">
                                        <p class="text-sm font-medium text-gray-700 mb-2">
                                            <svg class="w-4 h-4 inline mr-1 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Inclusief {{ $package->routes->count() }} routes:
                                        </p>
                                        <ul class="text-sm text-gray-600 ml-6 space-y-1">
                                            @foreach($package->routes as $route)
                                                <li class="flex items-start">
                                                    <span class="text-teal-500 mr-2">•</span>
                                                    <span>{{ $route->name }} ({{ $route->city }} - {{ $route->difficulty }})</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                                <div class="ml-6 flex-shrink-0">
                                    <span class="text-2xl font-bold text-teal-600">{{ $package->formatted_price }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Totaal sectie -->
                <div class="bg-gray-50 px-6 py-4 border-t-2 border-teal-600">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-600">Totaalbedrag</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $packages->count() }} {{ $packages->count() == 1 ? 'pakket' : 'pakketten' }}</p>
                        </div>
                        <span class="text-3xl font-bold text-gray-900">€{{ number_format($total, 2, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Belangrijke informatie -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="text-sm text-blue-800">
                        <p class="font-semibold mb-1">Na je aankoop:</p>
                        <ul class="list-disc list-inside space-y-1 ml-2">
                            <li>Krijg je direct toegang tot alle routes in je gekochte pakketten</li>
                            <li>Vind je je pakketten terug op je persoonlijke dashboard</li>
                            <li>Kun je de routes bekijken en oefenen wanneer je maar wilt</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Actie knoppen -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('cart.show') }}"
                   class="flex-1 bg-gray-200 text-gray-800 font-semibold py-4 px-6 rounded-lg hover:bg-gray-300 transition-colors text-center">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Terug naar winkelmandje
                </a>

                <form action="{{ route('cart.purchase') }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit"
                            class="w-full bg-teal-600 text-white font-semibold py-4 px-6 rounded-lg hover:bg-teal-700 transition-colors flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Bevestig aankoop
                    </button>
                </form>
            </div>

            <!-- Kleine disclaimer onderaan -->
            <p class="text-center text-xs text-gray-500 mt-6">
                Door je aankoop te bevestigen ga je akkoord met onze algemene voorwaarden
            </p>
        </div>
    </div>
@endsection
