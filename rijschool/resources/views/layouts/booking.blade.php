@extends('layouts.Service')

@section('content')
<main class="max-w-4xl mx-auto px-6 py-16">
    <h1 class="text-3xl font-extrabold mb-6">Boek je proefles</h1>

    @php
        $serviceId = request()->query('service_id');
        $service = \App\Models\Service::find($serviceId);
    @endphp

    @if($service)
        <div class="bg-white rounded-2xl shadow p-6 mb-8">
            <h2 class="text-2xl font-semibold mb-2">{{ $service->name }}</h2>
            <p class="text-gray-600 mb-2">{{ $service->description }}</p>
            @if($service->price)
                <p class="text-gray-800 font-semibold">Prijs: &euro;{{ number_format($service->price, 2, ',', '.') }}</p>
            @endif
        </div>
    @else
        <p class="text-red-600 mb-6">
            Geen service geselecteerd. Kies een dienst op de 
            <a href="{{ route('services.index') }}" class="underline text-blue-600">dienstenpagina</a>.
        </p>
    @endif

    <form action="{{ route('bookings.store') }}" method="POST" class="bg-white rounded-2xl shadow p-6">
        @csrf
        <input type="hidden" name="service_id" value="{{ $serviceId }}">

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Naam</label>
            <input type="text" name="name" id="name" required
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
            <input type="email" name="email" id="email" required
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
        </div>

        <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Telefoon</label>
            <input type="text" name="phone" id="phone" required
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
        </div>

        <div class="mb-4">
            <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Gewenste datum</label>
            <input type="date" name="date" id="date" required
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
        </div>

        <div class="mb-6">
            <label for="time" class="block text-sm font-medium text-gray-700 mb-1">Gewenste tijd</label>
            <input type="time" name="time" id="time" required
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
        </div>

        <button type="submit"
                class="w-full bg-blue-900 text-white font-semibold px-4 py-3 rounded-lg hover:bg-blue-800 transition duration-300">
            Boek proefles
        </button>
    </form>
</main>
@endsection
