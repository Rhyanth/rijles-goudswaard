<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $route->name }}
        </h2>
    </x-slot>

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
                            <h2 class="text-xl font-semibold text-gray-800 mb-3">
                                📝 Beschrijving
                            </h2>
                            <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                                {{ $route->description }}
                            </p>
                        </div>
                    @endif

                    <!-- Extra informatie sectie -->
                    <div class="border-t pt-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">
                            ℹ️ Route Informatie
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-600 mb-1">Locatie</p>
                                <p class="font-semibold text-gray-800">{{ $route->city }}</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-600 mb-1">Niveau</p>
                                <p class="font-semibold text-gray-800">{{ $route->difficulty }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Terug knop -->
                    <div class="mt-8 pt-6 border-t">
                        <a href="{{ route('user.dashboard') }}"
                           class="inline-flex items-center bg-gray-200 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-300 transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Terug naar routes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
