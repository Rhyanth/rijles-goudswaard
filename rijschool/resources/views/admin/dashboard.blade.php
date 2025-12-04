@extends('layouts.layoutadmin')

@section('topmenu')
    <nav class="card">
        <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
            <div class="relative flex items-center justify-between h-16">
                <div class="flex-1 flex items-center justify-center sm:items-stretch sm:justify-start">
                    <div class="sm:block sm:ml-6">
                        <div class="flex space-x-4">
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-800 px-3 py-2 rounded-md text-sm font-medium bg-gray-200" aria-current="page">Dashboard</a>
                            <a href="{{ route('admin.routes.index') }}" class="text-gray-800 hover:text-teal-600 transition ease-in-out duration-500 px-3 py-2 rounded-md text-sm font-medium">Routes</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
@endsection

@section('content')
    <div class="card mt-6">
        <div class="card-body">
            <h1 class="text-2xl font-semibold mb-6">Admin Dashboard</h1>

            <!-- Statistieken Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                <!-- Gebruikers Card -->
                <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                    <h5 class="text-gray-600 font-semibold mb-2">Gebruikers</h5>
                    <p class="text-4xl font-bold text-gray-800">{{ $userCount ?? 0 }}</p>
                </div>

                <!-- Lessen Card -->
                <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                    <h5 class="text-gray-600 font-semibold mb-2">Lessen</h5>
                    <p class="text-4xl font-bold text-gray-800">{{ $lessonCount ?? 0 }}</p>
                </div>

                <!-- Actieve Gebruikers Card -->
                <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                    <h5 class="text-gray-600 font-semibold mb-2">Actieve Gebruikers</h5>
                    <p class="text-4xl font-bold text-gray-800">{{ $activeUsers ?? 0 }}</p>
                </div>

            </div>

            <!-- Management Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                <!-- Routes Beheren Card -->
                <a href="{{ route('admin.routes.index') }}"
                   class="bg-white rounded-lg shadow-sm p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold mb-2">📍 Routes Beheren</h3>
                    <p class="text-gray-600">Beheer alle rijschool routes</p>
                </a>

                <!-- Pakketten Beheren Card -->
                <a href="{{ route('admin.packages.index') }}"
                   class="bg-white rounded-lg shadow-sm p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold mb-2">📦 Pakketten Beheren</h3>
                    <p class="text-gray-600">Beheer alle rijexamen pakketten</p>
                </a>
<<<<<<< HEAD
                <!-- Pakketten Beheren Card -->
                <a href="{{ route('admin.videos.index') }}"
                   class="bg-white rounded-lg shadow-sm p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold mb-2">💡 quizes Beheren</h3>
                    <p class="text-gray-600">Beheer alle quizes</p>
                </a>
<!-- Pakketten Beheren Card -->
                <a href="{{ route('admin.videos.index') }}"
                   class="bg-white rounded-lg shadow-sm p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold mb-2">📸Video's beheren</h3>
                    <p class="text-gray-600">Beheer alle  video's</p>
                </a>
=======


>>>>>>> 589504884c8b7280dd5eb57f5109dd6c0e5327b6
            </div>

            <!-- Activiteiten Tabel -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold mb-4">Laatste Activiteiten</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gebruiker</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actie</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Datum</th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($activities ?? [] as $activity)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $activity->user->name ?? 'Onbekend' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $activity->description }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $activity->created_at->format('d-m-Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                    Nog geen activiteiten gevonden.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection
