@extends('layouts.layoutuser')

@section('content')
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-8">
                    <!-- Route Header -->
                    <div class="border-b pb-6 mb-6">
                        <h1 class="text-3xl font-bold text-gray-800 mb-4">
                            {{ $route->name }}
                        </h1>

                        <!-- Info badges -->
                        <div class="flex flex-wrap gap-4">
                            <!-- Stad -->
                            <div class="flex items-center bg-gray-100 px-4 py-2 rounded-lg">
                                <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="font-semibold text-gray-700">{{ $route->city }}</span>
                            </div>

                            <!-- Moeilijkheidsgraad -->
                            <div class="flex items-center px-4 py-2 rounded-lg
                            @if($route->difficulty == 'Makkelijk')
                                bg-green-100
                            @elseif($route->difficulty == 'Gemiddeld')
                                bg-yellow-100
                            @else
                                bg-red-100
                            @endif">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                </svg>
                                <span class="font-semibold
                                @if($route->difficulty == 'Makkelijk')
                                    text-green-800
                                @elseif($route->difficulty == 'Gemiddeld')
                                    text-yellow-800
                                @else
                                    text-red-800
                                @endif">
                                Moeilijkheid: {{ $route->difficulty }}
                            </span>
                            </div>
                        </div>
                    </div>

                    <!-- Beschrijving -->
                    @if($route->description)
                        <div class="mb-8">
                            <h2 class="text-xl font-semibold text-gray-800 mb-3 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Beschrijving
                            </h2>
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                                    {{ $route->description }}
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- Extra informatie sectie -->
                    <div class="border-t pt-6 mb-8">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Route Informatie
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-lg border border-blue-200">
                                <p class="text-sm text-blue-600 font-medium mb-2">📍 Locatie</p>
                                <p class="text-xl font-bold text-blue-900">{{ $route->city }}</p>
                            </div>
                            <div class="bg-gradient-to-br from-teal-50 to-teal-100 p-6 rounded-lg border border-teal-200">
                                <p class="text-sm text-teal-600 font-medium mb-2">📊 Niveau</p>
                                <p class="text-xl font-bold text-teal-900">{{ $route->difficulty }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tips sectie -->
                    <div class="bg-gradient-to-r from-teal-50 to-blue-50 border-l-4 border-teal-500 p-6 rounded-lg mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                            💡 Tips voor deze route
                        </h3>
                        <ul class="space-y-2 text-gray-700">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 mr-2 text-teal-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>Oefen deze route meerdere keren om alle bijzonderheden goed te leren kennen</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 mr-2 text-teal-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>Let extra op bij kruispunten en voorrangssituaties</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 mr-2 text-teal-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>Bespreek eventuele vragen met je instructeur tijdens de volgende rijles</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Terug knop -->
                    <div class="pt-6 border-t">
                        <a href="{{ route('user.packages') }}"
                           class="inline-flex items-center bg-teal-600 text-white px-6 py-3 rounded-lg hover:bg-teal-700 transition-colors shadow-md">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Terug naar mijn pakketten
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
