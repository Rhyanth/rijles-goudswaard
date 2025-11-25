<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Routes Beheren
            </h2>
            <div class="flex space-x-4">
                <a href="{{ route('admin.routes.index') }}" class="text-gray-800 px-3 py-2 rounded-md text-sm font-medium bg-gray-200">
                    Overzicht Route
                </a>
                <a href="{{ route('admin.routes.create') }}" class="text-gray-800 hover:text-teal-600 transition px-3 py-2 rounded-md text-sm font-medium">
                    Route Toevoegen
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success messages -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Routes table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="w-full whitespace-no-wrap">
                        <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                            <th class="px-4 py-3">Naam</th>
                            <th class="px-4 py-3">Stad</th>
                            <th class="px-4 py-3">Moeilijkheid</th>
                            <th class="px-4 py-3">Edit</th>
                            <th class="px-4 py-3">Delete</th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y">
                        @forelse($routes as $route)
                            <tr class="text-gray-700">
                                <td class="px-4 py-3 text-sm">{{ $route->name }}</td>
                                <td class="px-4 py-3 text-sm">{{ $route->city }}</td>
                                <td class="px-4 py-3 text-sm">{{ $route->difficulty }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.routes.edit', $route->id) }}" class="text-blue-600 hover:text-blue-800">
                                        Wijzigen
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('admin.routes.destroy', $route->id) }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800"
                                                onclick="return confirm('Weet je zeker dat je deze route wilt verwijderen?')">
                                            Verwijderen
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-3 text-center text-gray-500">
                                    Geen routes gevonden. <a href="{{ route('admin.routes.create') }}" class="text-blue-600 hover:underline">Voeg de eerste toe!</a>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $routes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
