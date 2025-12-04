@extends('layouts.layoutpublic')

@section('content')
    <div class="min-h-screen bg-gray-50">

        <!-- Hero Sectie -->
        <div class="bg-gradient-to-r from-blue-600 to-teal-600 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    Onze Tarieven & Pakketten
                </h1>
                <p class="text-xl text-blue-100">
                    Kies het pakket dat bij jouw niveau en budget past
                </p>
            </div>
        </div>

        <!-- Intro tekst -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">
                    Flexibele pakketten voor elke leerling
                </h2>
                <p class="text-gray-600 text-lg">
                    Bij Rijschool Goudswaard bieden we verschillende pakketten aan, van beginners tot gevorderden.
                    Elk pakket bevat toegang tot onze online leerplatform met oefenroutes en studiemateriaal.
                </p>
            </div>

            <!-- Pakketten Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($packages as $package)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 flex flex-col">

                        <!-- Package Header -->
                        <div class="bg-gradient-to-br from-blue-500 to-teal-500 text-white p-6">
                            <h3 class="text-2xl font-bold mb-2">{{ $package->name }}</h3>
                            <div class="flex items-baseline">
                                <span class="text-4xl font-bold">€{{ number_format($package->price, 2, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Package Body -->
                        <div class="p-6 flex-grow">
                            @if($package->description)
                                <p class="text-gray-600 mb-6">
                                    {{ $package->description }}
                                </p>
                            @endif

                            <!-- Routes Info -->
                            <div class="mb-6">
                                <h4 class="font-semibold text-gray-900 mb-3 flex items-center">
                                    <svg class="w-5 h-5 text-teal-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                    Dit pakket bevat:
                                </h4>
                                <ul class="space-y-2">
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span class="text-gray-700">{{ $package->routes->count() }} oefenroutes</span>
                                    </li>
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span class="text-gray-700">Online leerplatform toegang</span>
                                    </li>
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span class="text-gray-700">Levenslange toegang</span>
                                    </li>
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span class="text-gray-700">Interactieve kaarten</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Routes Lijst -->
                            @if($package->routes->count() > 0)
                                <div class="border-t pt-4">
                                    <p class="text-sm font-semibold text-gray-700 mb-2">Beschikbare routes:</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($package->routes->take(3) as $route)
                                            <span class="inline-block bg-gray-100 text-gray-700 text-xs px-3 py-1 rounded-full">
                                            {{ $route->city }}
                                        </span>
                                        @endforeach
                                        @if($package->routes->count() > 3)
                                            <span class="inline-block bg-gray-100 text-gray-700 text-xs px-3 py-1 rounded-full">
                                            +{{ $package->routes->count() - 3 }} meer
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Package Footer -->
                        <div class="p-6 pt-0">
                            <form action="{{ route('cart.add', $package) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full bg-teal-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-teal-700 transition-colors shadow-md flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    Toevoegen aan winkelmandje
                                </button>
                            </form>
                        </div>

                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <p class="text-gray-500 text-lg">Er zijn momenteel geen pakketten beschikbaar.</p>
                        <p class="text-gray-400 text-sm mt-2">Neem contact met ons op voor meer informatie.</p>
                    </div>
                @endforelse
            </div>

            <!-- Extra Info Sectie -->
            <div class="mt-16 bg-gradient-to-r from-blue-50 to-teal-50 rounded-lg p-8 border border-blue-200">
                <div class="text-center max-w-3xl mx-auto">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Heb je vragen over onze pakketten?</h3>
                    <p class="text-gray-700 mb-6">
                        Weet je niet welk pakket het beste bij je past? Neem contact met ons op en we helpen je graag verder met het maken van de juiste keuze!
                    </p>
                    <a href="{{ route('contact') }}"
                       class="inline-block bg-teal-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-teal-700 transition-colors shadow-md">
                        Neem Contact Op
                    </a>
                </div>
            </div>

            <!-- Waarom Online Leren -->
            <div class="mt-16 grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 text-blue-600 rounded-full mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Oefenen wanneer je wilt</h3>
                    <p class="text-gray-600">24/7 toegang tot alle routes en materiaal, ook op je mobiel</p>
                </div>

                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-teal-100 text-teal-600 rounded-full mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Volg je voortgang</h3>
                    <p class="text-gray-600">Zie precies welke routes je al hebt geoefend en waar je staat</p>
                </div>

                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 text-blue-600 rounded-full mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Eenmalige betaling</h3>
                    <p class="text-gray-600">Geen abonnementen, één keer betalen en levenslang toegang</p>
                </div>
            </div>

        </div>

    </div>
@endsection
