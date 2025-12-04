@extends('layouts.layoutpublic')

@section('content')
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-8 text-center">
                <h1 class="text-3xl font-bold text-gray-900">Bijna klaar!</h1>
                <p class="mt-2 text-gray-600">
                    Om je bestelling af te ronden, heb je een account nodig
                </p>
            </div>

            <!-- Samenvatting van bestelling -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Je bestelling</h2>
                <div class="space-y-2">
                    @foreach($packages as $package)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700">{{ $package->name }}</span>
                            <span class="font-semibold text-gray-900">{{ $package->formatted_price }}</span>
                        </div>
                    @endforeach
                    <div class="border-t pt-2 mt-2">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-gray-900">Totaal</span>
                            <span class="font-bold text-teal-600 text-xl">€{{ number_format($total, 2, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Keuze tussen login en registreren -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Al een account -->
                <div class="bg-white rounded-lg shadow-md p-8 text-center border-2 border-transparent hover:border-teal-500 transition-all">
                    <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Ik heb al een account</h3>
                    <p class="text-gray-600 mb-6">
                        Log in met je bestaande gegevens om verder te gaan
                    </p>
                    <a href="{{ route('login') }}?redirect={{ urlencode(route('cart.checkout')) }}"
                       class="block w-full bg-teal-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-teal-700 transition-colors">
                        Inloggen
                    </a>
                </div>

                <!-- Nieuw account -->
                <div class="bg-white rounded-lg shadow-md p-8 text-center border-2 border-transparent hover:border-blue-500 transition-all">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Ik ben nieuw</h3>
                    <p class="text-gray-600 mb-6">
                        Maak snel een gratis account aan om je bestelling af te ronden
                    </p>
                    <a href="{{ route('register') }}?redirect={{ urlencode(route('cart.checkout')) }}"
                       class="block w-full bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-blue-700 transition-colors">
                        Account Aanmaken
                    </a>
                </div>

            </div>

            <p class="text-center text-sm text-gray-500 mt-6">
                Je winkelmandje blijft bewaard terwijl je inlogt of registreert
            </p>
        </div>
    </div>
@endsection
