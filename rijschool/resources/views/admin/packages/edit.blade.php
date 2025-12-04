@extends('layouts.layoutadmin')

@section('breadcrumb')
    <nav class="card">
        <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
            <div class="relative flex items-center justify-between h-16">
                <div class="flex-1 flex items-center justify-center sm:items-stretch sm:justify-start">
                    <div class="sm:block sm:ml-6">
                        <div class="flex space-x-4">
                            <a href="{{ route('admin.packages.index') }}" class="text-gray-800 hover:text-teal-600 transition ease-in-out duration-500 px-3 py-2 rounded-md text-sm font-medium">Overzicht Pakketten</a>
                            <a href="{{ route('admin.packages.create') }}" class="text-gray-800 hover:text-teal-600 transition ease-in-out duration-500 px-3 py-2 rounded-md text-sm font-medium">Pakket Toevoegen</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
@endsection

@section('content')
    <div class="card mt-6">
        <div class="card-header flex flex-row justify-between">
            <h1 class="h6">Pakket Bewerken: {{ $package->name }}</h1>
        </div>

        <!-- Errors -->
        @if($errors->any())
            <div class="bg-red-200 text-red-900 rounded-lg shadow-md p-6 pr-10 mb-8 mx-6 mt-4">
                <ul class="mt-3 list-disc list-inside text-sm text-red-600">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card-body">
            <form action="{{ route('admin.packages.update', $package->id) }}" method="POST" class="shadow-md rounded-lg px-8 pt-6 pb-8 mb-4">
                @csrf
                @method('PUT')

                <!-- Naam van het pakket -->
                <label class="block text-sm mb-4">
                    <span class="text-gray-700 font-semibold">Pakket Naam</span>
                    <input class="block rounded w-full p-2 mt-1 border border-gray-300 focus:border-teal-400
                        focus:outline-none focus:shadow-outline-teal form-input"
                           name="name"
                           value="{{ old('name', $package->name) }}"
                           type="text"
                           required/>
                </label>

                <!-- Prijs -->
                <label class="block text-sm mb-4">
                    <span class="text-gray-700 font-semibold">Prijs (€)</span>
                    <input class="block rounded w-full p-2 mt-1 border border-gray-300 focus:border-teal-400
                        focus:outline-none focus:shadow-outline-teal form-input"
                           name="price"
                           value="{{ old('price', $package->price) }}"
                           type="number"
                           step="0.01"
                           min="0"
                           required/>
                </label>

                <!-- Beschrijving -->
                <label class="block text-sm mb-4">
                    <span class="text-gray-700 font-semibold">Beschrijving</span>
                    <textarea
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                        focus:outline-none focus:shadow-outline"
                        name="description"
                        rows="4">{{ old('description', $package->description) }}</textarea>
                </label>

                <!-- Routes selecteren met checkboxes -->
                <div class="block mb-6">
                    <span class="text-gray-700 font-semibold block mb-3">Selecteer Routes voor dit Pakket</span>
                    <p class="text-sm text-gray-600 mb-3">Kies minimaal 1 route die bij dit pakket hoort:</p>

                    @if($routes->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($routes as $route)
                                <label class="flex items-start p-3 border border-gray-300 rounded hover:bg-gray-50 cursor-pointer">
                                    <input type="checkbox"
                                           name="routes[]"
                                           value="{{ $route->id }}"
                                           {{ in_array($route->id, old('routes', $package->routes->pluck('id')->toArray())) ? 'checked' : '' }}
                                           class="mt-1 mr-3">
                                    <div>
                                        <span class="font-semibold text-gray-800">{{ $route->name }}</span>
                                        <span class="text-sm text-gray-600 block">{{ $route->city }} - {{ $route->difficulty }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <p class="text-red-600 text-sm">Er zijn nog geen routes beschikbaar.</p>
                    @endif
                </div>

                <!-- Buttons -->
                <div class="flex space-x-4">
                    <button type="submit"
                            class="mt-2 px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150
                    bg-teal-600 border border-transparent rounded-lg active:bg-teal-600 hover:bg-teal-700
                    focus:outline-none focus:shadow-outline-teal">Pakket Opslaan</button>

                    <a href="{{ route('admin.packages.index') }}"
                       class="mt-2 px-4 py-2 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150
                    bg-gray-300 border border-transparent rounded-lg active:bg-gray-300 hover:bg-gray-400
                    focus:outline-none focus:shadow-outline-gray">Annuleren</a>
                </div>
            </form>
        </div>
    </div>
@endsection
