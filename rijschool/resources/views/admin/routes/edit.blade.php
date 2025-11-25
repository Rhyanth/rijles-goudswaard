<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Route Bewerken
            </h2>
            <div class="flex space-x-4">
                <a href="{{ route('admin.routes.index') }}" class="text-gray-800 hover:text-teal-600 transition px-3 py-2 rounded-md text-sm font-medium">
                    Overzicht Route
                </a>
                <a href="{{ route('admin.routes.create') }}" class="text-gray-800 hover:text-teal-600 transition px-3 py-2 rounded-md text-sm font-medium">
                    Route Toevoegen
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Route Bewerken: {{ $route->name }}</h3>

                    <!-- Errors -->
                    @if($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Form -->
                    <form action="{{ route('admin.routes.update', $route->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2" for="name">
                                Naam
                            </label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name', $route->name) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2" for="city">
                                Stad
                            </label>
                            <input type="text"
                                   name="city"
                                   id="city"
                                   value="{{ old('city', $route->city) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2" for="description">
                                Beschrijving
                            </label>
                            <textarea name="description"
                                      id="description"
                                      rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500">{{ old('description', $route->description) }}</textarea>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2" for="difficulty">
                                Moeilijkheid
                            </label>
                            <select name="difficulty"
                                    id="difficulty"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500">
                                <option value="Makkelijk" {{ old('difficulty', $route->difficulty) == 'Makkelijk' ? 'selected' : '' }}>Makkelijk</option>
                                <option value="Gemiddeld" {{ old('difficulty', $route->difficulty) == 'Gemiddeld' ? 'selected' : '' }}>Gemiddeld</option>
                                <option value="Moeilijk" {{ old('difficulty', $route->difficulty) == 'Moeilijk' ? 'selected' : '' }}>Moeilijk</option>
                            </select>
                        </div>

                        <div class="flex space-x-4">
                            <button type="submit"
                                    class="bg-teal-600 text-gray-600 px-6 py-2 rounded-lg hover:bg-teal-700 transition">
                                Opslaan
                            </button>
                            <a href="{{ route('admin.routes.index') }}"
                               class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition">
                                Annuleren
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
