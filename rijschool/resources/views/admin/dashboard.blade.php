<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Routes Beheren Card -->
                <a href="{{ route('admin.routes.index') }}" class="bg-white overflow-hidden shadow-sm rounded-lg p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold mb-2">📍 Routes Beheren</h3>
                    <p class="text-gray-600">Beheer alle rijschool routes</p>
                </a>

                <!-- Pakketten Beheren Card -->
                <a href="{{ route('admin.pakketten.index') }}" class="bg-white overflow-hidden shadow-sm rounded-lg p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold mb-2">📦 Pakketten Beheren</h3>
                    <p class="text-gray-600">Beheer alle pakketten</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
