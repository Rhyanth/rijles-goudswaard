@extends('layouts.layoutpublic')

@section('content')
    <div class="min-h-screen bg-gradient-to-b from-gray-50 to-gray-100 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">

            <!-- Hoofdtitel en uitleg -->
            <div class="text-center mb-12">
                <div class="mx-auto h-16 w-16 bg-teal-100 rounded-full flex items-center justify-center mb-6">
                    <svg class="h-8 w-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h1 class="text-4xl font-extrabold text-gray-900 mb-4">
                    Bijna klaar om te beginnen!
                </h1>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Om je pakketten veilig te bewaren en overal toegang te hebben tot je rijlessen, hebben we een account nodig. Dit duurt minder dan een minuut en is volledig gratis.
                </p>
            </div>

            <!-- Overzicht van wat ze gaan kopen -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 text-teal-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    Je winkelmandje
                </h2>

                <div class="space-y-3">
                    @foreach($packages as $package)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $package->name }}</h3>
                                <p class="text-sm text-gray-600 mt-1">
                                    {{ $package->routes->count() }} {{ $package->routes->count() == 1 ? 'route' : 'routes' }} beschikbaar
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-bold text-teal-600">€{{ number_format($package->price, 2, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Totaal -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <span class="text-xl font-bold text-gray-900">Totaal</span>
                        <span class="text-2xl font-bold text-teal-600">€{{ number_format($total, 2, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Keuze tussen login en registratie -->
            <div class="grid md:grid-cols-2 gap-6">

                <!-- Optie 1: Bestaand account -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 text-white">
                        <div class="flex items-center justify-center mb-4">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-center">Ik heb al een account</h3>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-6 text-center">
                            Log in met je bestaande gegevens om direct door te gaan naar de checkout.
                        </p>
                        <a href="{{ route('login') }}"
                           class="block w-full bg-blue-600 text-white text-center py-3 px-6 rounded-lg font-semibold hover:bg-blue-700 transition duration-150">
                            Inloggen
                        </a>
                        <p class="text-xs text-gray-500 text-center mt-4">
                            Je wordt na het inloggen automatisch doorgestuurd naar de checkout
                        </p>
                    </div>
                </div>

                <!-- Optie 2: Nieuw account -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 border-2 border-teal-500">
                    <div class="bg-gradient-to-r from-teal-500 to-teal-600 p-6 text-white relative">
                        <div class="absolute top-2 right-2">
                            <span class="bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded">AANBEVOLEN</span>
                        </div>
                        <div class="flex items-center justify-center mb-4">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-center">Nieuw account aanmaken</h3>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-teal-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-sm text-gray-600">Direct toegang tot al je gekochte pakketten</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-teal-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-sm text-gray-600">Oefenen wanneer en waar je maar wilt</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-teal-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-sm text-gray-600">Houd je voortgang bij</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-teal-600 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-sm text-gray-600">100% gratis, geen verborgen kosten</span>
                            </li>
                        </ul>
                        <a href="{{ route('register') }}"
                           class="block w-full bg-teal-600 text-white text-center py-3 px-6 rounded-lg font-semibold hover:bg-teal-700 transition duration-150">
                            Account Aanmaken
                        </a>
                        <p class="text-xs text-gray-500 text-center mt-4">
                            Duurt minder dan een minuut • Geen creditcard nodig
                        </p>
                    </div>
                </div>

            </div>

            <!-- Extra geruststelling onderaan -->
            <div class="mt-8 text-center">
                <div class="inline-flex items-center text-sm text-gray-600">
                    <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Je gegevens zijn veilig en worden nooit gedeeld met derden
                </div>
            </div>

        </div>
    </div>
@endsection
