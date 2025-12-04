@extends('layouts.layoutadmin')

@section('breadcrumb')
    <nav class="card">
        <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
            <div class="relative flex items-center justify-between h-16">
                <div class="flex-1 flex items-center justify-center sm:items-stretch sm:justify-start">
                    <div class="sm:block sm:ml-6">
                        <div class="flex space-x-4">
                            <a href="{{ route('admin.routes.index') }}" class="text-gray-800 hover:text-teal-600 transition ease-in-out duration-500 px-3 py-2 rounded-md text-sm font-medium">Overzicht Route</a>
                            <a href="{{ route('admin.routes.create') }}" class="text-gray-800 hover:text-teal-600 transition ease-in-out duration-500 px-3 py-2 rounded-md text-sm font-medium">Route Toevoegen</a>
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
            <h1 class="h6">Route Bewerken: {{ $route->name }}</h1>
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
            <form action="{{ route('admin.routes.update', $route->id) }}" method="POST" class="shadow-md rounded-lg px-8 pt-6 pb-8 mb-4">
                @csrf
                @method('PUT')

                <label class="block text-sm mb-4">
                    <span class="text-gray-700 font-semibold">Naam</span>
                    <input class="block rounded w-full p-2 mt-1 border border-gray-300 focus:border-teal-400
                        focus:outline-none focus:shadow-outline-teal form-input"
                           name="name" value="{{ old('name', $route->name) }}" type="text" required/>
                </label>

                <label class="block text-sm mb-4">
                    <span class="text-gray-700 font-semibold">Stad</span>
                    <input class="block rounded w-full p-2 mt-1 border border-gray-300 focus:border-teal-400
                        focus:outline-none focus:shadow-outline-teal form-input"
                           name="city" value="{{ old('city', $route->city) }}" type="text" required/>
                </label>

                <label class="block text-sm mb-4">
                    <span class="text-gray-700 font-semibold">Beschrijving</span>
                    <textarea
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                        focus:outline-none focus:shadow-outline" name="description"
                        rows="4">{{ old('description', $route->description) }}</textarea>
                </label>

                <label class="block text-sm mb-4">
                    <span class="text-gray-700 font-semibold">Moeilijkheid</span>
                    <select name="difficulty"
                            class="block rounded w-full p-2 mt-1 border border-gray-300 focus:border-teal-400
                        focus:outline-none focus:shadow-outline-teal form-input">
                        <option value="Makkelijk" {{ old('difficulty', $route->difficulty) == 'Makkelijk' ? 'selected' : '' }}>Makkelijk</option>
                        <option value="Gemiddeld" {{ old('difficulty', $route->difficulty) == 'Gemiddeld' ? 'selected' : '' }}>Gemiddeld</option>
                        <option value="Moeilijk" {{ old('difficulty', $route->difficulty) == 'Moeilijk' ? 'selected' : '' }}>Moeilijk</option>
                    </select>
                </label>

                <div class="flex space-x-4">
                    <button type="submit"
                            class="mt-2 px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150
                    bg-teal-600 border border-transparent rounded-lg active:bg-teal-600 hover:bg-teal-700
                    focus:outline-none focus:shadow-outline-teal">Opslaan</button>
                    <a href="{{ route('admin.routes.index') }}"
                       class="mt-2 px-4 py-2 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150
                    bg-gray-300 border border-transparent rounded-lg active:bg-gray-300 hover:bg-gray-400
                    focus:outline-none focus:shadow-outline-gray">Annuleren</a>
                </div>
            </form>
        </div>
    </div>
@endsection
