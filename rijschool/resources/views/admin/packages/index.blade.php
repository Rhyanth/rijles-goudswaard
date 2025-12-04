@extends('layouts.layoutadmin')
@section('breadcrumb')
    <div class="card-header flex flex-row justify-between items-center">
        <h1 class="h6">Pakketten Beheer</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-teal-600 hover:text-teal-700 transition">
            <i class="fad fa-home mr-1"></i>
            Dashboard
        </a>
        <a href="{{ route('admin.packages.create') }}"
           class="inline-flex items-center px-4 py-2 bg-teal-600 text-white text-sm font-semibold rounded-lg hover:bg-teal-700 transition duration-150">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Nieuw Pakket
        </a>
    </div>
@endsection
@section('content')
    <div class="card mt-6">
        <div class="card-header flex flex-row justify-between">
            <h1 class="h6">Pakketten Beheer</h1>
        </div>

        <!-- Success messages -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 mx-6 mt-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="card-body">
            <div class="overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                        <th class="px-4 py-3">Naam</th>
                        <th class="px-4 py-3">Prijs</th>
                        <th class="px-4 py-3">Aantal Routes</th>
                        <th class="px-4 py-3">Beschrijving</th>
                        <th class="px-4 py-3">Edit</th>
                        <th class="px-4 py-3">Delete</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y">
                    @forelse($packages as $package)
                        <tr class="text-gray-700">
                            <td class="px-4 py-3 text-sm font-semibold">{{ $package->name }}</td>
                            <td class="px-4 py-3 text-sm">{{ $package->formatted_price }}</td>
                            <td class="px-4 py-3 text-sm">{{ $package->routes_count }} routes</td>
                            <td class="px-4 py-3 text-sm">{{ Str::limit($package->description, 50) }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.packages.edit', $package->id) }}" class="text-blue-600 hover:text-blue-800">
                                    Wijzigen
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.packages.destroy', $package->id) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800"
                                            onclick="return confirm('Weet je zeker dat je dit pakket wilt verwijderen?')">
                                        Verwijderen
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-3 text-center text-gray-500">
                                Geen pakketten gevonden. <a href="{{ route('admin.packages.create') }}" class="text-blue-600 hover:underline">Voeg het eerste pakket toe!</a>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
