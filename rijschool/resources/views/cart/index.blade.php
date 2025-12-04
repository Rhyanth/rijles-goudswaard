@extends('layouts.layoutpublic')

@section('content')
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Winkelmandje</h1>
                <p class="mt-2 text-gray-600">Bekijk je geselecteerde pakketten en ga door naar de checkout</p>
            </div>

            <!-- Success/Info Messages -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('info'))
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-6">
                    {{ session('info') }}
                </div>
            @endif

            <!-- Cart Content -->
            @if($packages->count() > 0)
                <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
                    <!-- Cart Items -->
                    <div class="divide-y divide-gray-200">
                        @foreach($packages as $package)
                            <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between hover:bg-gray-50">
                                <!-- Package Info -->
                                <div class="flex-1 mb-4 sm:mb-0">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $package->name }}</h3>
                                    <p class="text-sm text-gray-600 mt-1">{{ $package->routes->count() }} routes inbegrepen</p>

                                    <!-- Show first few routes -->
                                    @if($package->routes->count() > 0)
                                        <div class="mt-2 text-sm text-gray-500">
                                            Inclusief:
                                            @foreach($package->routes->take(2) as $route)
                                                <span class="inline-block">{{ $route->name }}</span>@if(!$loop->last), @endif
                                            @endforeach
                                            @if($package->routes->count() > 2)
                                                <span> + {{ $package->routes->count() - 2 }} meer</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <!-- Price and Remove Button -->
                                <div class="flex items-center space-x-4">
                                    <span class="text-2xl font-bold text-teal-600">{{ $package->formatted_price }}</span>

                                    <form action="{{ route('cart.remove', $package->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800 transition-colors"
                                                onclick="return confirm('Weet je zeker dat je dit pakket wilt verwijderen?')">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Total and Checkout -->
                    <div class="bg-gray-50 p-6 border-t border-gray-200">
                        <div class="flex justify-between items-center mb-6">
                            <span class="text-lg font-semibold text-gray-900">Totaal:</span>
                            <span class="text-3xl font-bold text-teal-600">€{{ number_format($total, 2, ',', '.') }}</span>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('home') }}"
                               class="flex-1 bg-gray-200 text-gray-800 font-semibold py-3 px-6 rounded-lg hover:bg-gray-300 transition-colors text-center">
                                Verder Winkelen
                            </a>

                            <a href="{{ route('cart.checkout') }}"
                               class="flex-1 bg-teal-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-teal-700 transition-colors text-center">
                                Doorgaan naar Checkout
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty Cart State -->
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <h2 class="text-2xl font-semibold text-gray-900 mb-2">Je winkelmandje is leeg</h2>
                    <p class="text-gray-600 mb-6">Voeg pakketten toe om te beginnen met leren!</p>
                    <a href="{{ route('home') }}"
                       class="inline-block bg-teal-600 text-white font-semibold py-3 px-8 rounded-lg hover:bg-teal-700 transition-colors">
                        Bekijk Onze Pakketten
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
