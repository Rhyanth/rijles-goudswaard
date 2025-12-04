@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">📹 Video Beheer</h1>

        {{-- Success melding --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                ✅ {{ session('success') }}
            </div>
        @endif

        {{-- Fouten --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORMULIER: NIEUWE VIDEO TOEVOEGEN --}}
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-xl font-bold mb-4">➕ Nieuwe Video</h2>

            <form action="{{ route('admin.videos.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block font-bold mb-2">Titel *</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                            class="w-full px-4 py-2 border rounded focus:outline-none focus:border-blue-500" required>
                    </div>

                    <div>
                        <label class="block font-bold mb-2">Video URL *</label>
                        <input type="url" name="url" value="{{ old('url') }}" placeholder="https://youtube.com/watch?v=..."
                            class="w-full px-4 py-2 border rounded focus:outline-none focus:border-blue-500" required>
                    </div>

                    <div>
                        <label class="block font-bold mb-2">Route (optioneel)</label>
                        <select name="route_id"
                            class="w-full px-4 py-2 border rounded focus:outline-none focus:border-blue-500">
                            <option value="">-- Geen route --</option>
                            @foreach($routes as $route)
                                <option value="{{ $route->id }}" {{ old('route_id') == $route->id ? 'selected' : '' }}>
                                    {{ $route->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold mb-2">Volgorde</label>
                        <input type="number" name="order" value="{{ old('order', 0) }}"
                            class="w-full px-4 py-2 border rounded focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2">Beschrijving (optioneel)</label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-2 border rounded focus:outline-none focus:border-blue-500">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
                    💾 Opslaan
                </button>
            </form>
        </div>

        {{-- TABEL: ALLE VIDEOS --}}
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h2 class="text-xl font-bold">📋 Alle Video's ({{ $videos->total() }})</h2>
            </div>

            @if($videos->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-semibold">ID</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold">Titel</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold">URL</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold">Route</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold">Volgorde</th>
                                    <th class="px-4 py-3 text-right text-sm font-semibold">Acties</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($videos as $video)
                                                {{-- NORMALE RIJ --}}
                                                <tr class="border-t hover:bg-gray-50" id="row-{{ $video->id }}">
                                                    <td class="px-4 py-3 text-sm">{{ $video->id }}</td>
                                                    <td class="px-4 py-3 font-semibold">{{ $video->title }}</td>
                                                    <td class="px-4 py-3">
                                                        <a href="{{ $video->url }}" target="_blank" class="text-blue-600 hover:underline text-sm">
                                                            Bekijk 🔗
                                                        </a>
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        @if($video->route)
                                                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-semibold">
                                                                {{ $video->route->name }}
                                                            </span>
                                                        @else
                                                            <span class="text-gray-400 text-sm">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-3 text-sm">{{ $video->order }}</td>
                                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                                        <button onclick="toggleEdit({{ $video->id }})"
                                                            class="text-blue-600 hover:underline text-sm mr-3" type="button">
                                                            ✏️ Bewerken
                                                        </button>

                                                        <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" class="inline"
                                                            onsubmit="return confirm('Weet je zeker dat je deze video wilt verwijderen?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-red-600 hover:underline text-sm">
                                                                🗑️ Verwijderen
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>

                                                {{-- BEWERKINGS RIJ (VERBORGEN) --}}
                                                <tr id="edit-{{ $video->id }}" class="hidden bg-yellow-50 border-t border-b-2 border-yellow-300">
                                                    <td colspan="6" class="px-4 py-4">
                                                        <form action="{{ route('admin.videos.update', $video) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')

                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                                                <div>
                                                                    <label class="block font-bold mb-2 text-sm">Titel *</label>
                                                                    <input type="text" name="title" value="{{ $video->title }}"
                                                                        class="w-full px-4 py-2 border rounded focus:outline-none focus:border-blue-500"
                                                                        required>
                                                                </div>

                                                                <div>
                                                                    <label class="block font-bold mb-2 text-sm">URL *</label>
                                                                    <input type="url" name="url" value="{{ $video->url }}"
                                                                        class="w-full px-4 py-2 border rounded focus:outline-none focus:border-blue-500"
                                                                        required>
                                                                </div>

                                                                <div>
                                                                    <label class="block font-bold mb-2 text-sm">Route</label>
                                                                    <select name="route_id"
                                                                        class="w-full px-4 py-2 border rounded focus:outline-none focus:border-blue-500">
                                                                        <option value="">-- Geen route --</option>
                                                                        @foreach($routes as $route)
                                                                            <option value="{{ $route->id }}" {{ $video->route_id == $route->id ? 'selected' : '' }}>
                                                                                {{ $route->name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div>
                                                                    <label class="block font-bold mb-2 text-sm">Volgorde</label>
                                                                    <input type="number" name="order" value="{{ $video->order }}"
                                                                        class="w-full px-4 py-2 border rounded focus:outline-none focus:border-blue-500">
                                                                </div>
                                                            </div>

                                                            <div class="mb-4">
                                                                <label class="block font-bold mb-2 text-sm">Beschrijving</label>
                                                                <textarea name="description" rows="3"
                                                                    class="w-full px-4 py-2 border rounded focus:outline-none focus:border-blue-500">{{ $video->description }}</textarea>
                                                            </div>

                                                            <div class="flex gap-2">
                                                                <button type="submit"
                                                                    class="bg-green-600 text-gray-700 px-6 py-2 rounded hover:bg-green-700 transition font-semibold">
                                                                    ✅ Bijwerken
                                                                </button>
                                                                <button type="button" onclick="toggleEdit({{ $video->id }})"
                                                                    class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400 transition font-semibold">
                                                                    ❌ Annuleren
                                                                </button>
                                                            </div>
                                    </div>
                                    </form>
                                    </td>
                                    </tr>
                                @endforeach
                    </tbody>
                    </table>
                </div>
            @else
            <div class="px-4 py-8 text-center text-gray-500">
                Geen video's gevonden. Voeg er een toe! 👆
            </div>
        @endif
    </div>

    {{-- Paginering --}}
    @if($videos->hasPages())
        <div class="mt-6">
            {{ $videos->links() }}
        </div>
    @endif
    </div>

    <script>
        function toggleEdit(id) {
            const editRow = document.getElementById('edit-' + id);

            if (!editRow) {
                console.error('Edit row not found for ID:', id);
                return;
            }

            if (editRow.classList.contains('hidden')) {
                // Verberg eerst alle andere edit rijen
                document.querySelectorAll('[id^="edit-"]').forEach(row => {
                    row.classList.add('hidden');
                });
                // Toon deze edit rij
                editRow.classList.remove('hidden');
            } else {
                // Verberg deze edit rij
                editRow.classList.add('hidden');
            }
        }
    </script>
@endsection