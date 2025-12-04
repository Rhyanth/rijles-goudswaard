{{--<x-app-layout>--}}
{{--    <x-slot name="header">--}}
{{--        <h2 class="font-semibold text-xl text-gray-800 leading-tight">--}}
{{--            📍 Alle Routes--}}
{{--        </h2>--}}
{{--    </x-slot>--}}

{{--    <div class="py-12">--}}
{{--        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">--}}
{{--            <!-- Intro tekst -->--}}
{{--            <div class="mb-8">--}}
{{--                <p class="text-gray-600">--}}
{{--                    Ontdek onze rijschoolroutes en kies de route die het beste bij jouw niveau past.--}}
{{--                </p>--}}
{{--            </div>--}}

{{--            <!-- Routes Grid -->--}}
{{--            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">--}}
{{--                @forelse($routes as $route)--}}
{{--                    <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-lg transition duration-300">--}}
{{--                        <div class="p-6">--}}
{{--                            <!-- Route naam -->--}}
{{--                            <h3 class="text-xl font-bold text-gray-800 mb-3">--}}
{{--                                {{ $route->name }}--}}
{{--                            </h3>--}}

{{--                            <!-- Route info -->--}}
{{--                            <div class="space-y-2 mb-4">--}}
{{--                                <!-- Stad -->--}}
{{--                                <div class="flex items-center text-gray-600">--}}
{{--                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
{{--                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>--}}
{{--                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                              d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>--}}
{{--                                    </svg>--}}
{{--                                    <span>{{ $route->city }}</span>--}}
{{--                                </div>--}}

{{--                                <!-- Moeilijkheidsgraad met kleur -->--}}
{{--                                <div class="flex items-center">--}}
{{--                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
{{--                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                              d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>--}}
{{--                                    </svg>--}}
{{--                                    <span class="px-3 py-1 rounded-full text-sm font-semibold--}}
{{--                                        @if($route->difficulty == 'Makkelijk')--}}
{{--                                            bg-green-100 text-green-800--}}
{{--                                        @elseif($route->difficulty == 'Gemiddeld')--}}
{{--                                            bg-yellow-100 text-yellow-800--}}
{{--                                        @else--}}
{{--                                            bg-red-100 text-red-800--}}
{{--                                        @endif">--}}
{{--                                        {{ $route->difficulty }}--}}
{{--                                    </span>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <!-- Beschrijving (kort) -->--}}
{{--                            @if($route->description)--}}
{{--                                <p class="text-gray-600 text-sm mb-4 line-clamp-3">--}}
{{--                                    {{ Str::limit($route->description, 100) }}--}}
{{--                                </p>--}}
{{--                            @endif--}}

{{--                            <!-- Bekijk details knop -->--}}
{{--                            <a href="{{ route('routes.show', $route->id) }}"--}}
{{--                               class="inline-block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">--}}
{{--                                Bekijk Details--}}
{{--                            </a>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                @empty--}}
{{--                    <div class="col-span-full text-center py-12">--}}
{{--                        <p class="text-gray-500 text-lg">Er zijn momenteel geen routes beschikbaar.</p>--}}
{{--                    </div>--}}
{{--                @endforelse--}}
{{--            </div>--}}

{{--            <!-- Pagination -->--}}
{{--            <div class="mt-8">--}}
{{--                {{ $routes->links() }}--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</x-app-layout>--}}
