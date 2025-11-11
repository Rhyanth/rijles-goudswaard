@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h1>{{ $package->name }}</h1>
        <p><strong>Beschrijving:</strong> {{ $package->description }}</p>
        <p><strong>Prijs:</strong> €{{ number_format($package->price, 2) }}</p>
        <p><strong>Niveau:</strong> {{ $package->level ?? 'Niet opgegeven' }}</p>

        @if($package->is_popular)
            <span style="color: green; font-weight: bold;">⭐ Populair pakket!</span>
        @endif

        <hr>

        <h2>Lessen in dit pakket</h2>
        @if($package->lessons->count() > 0)
            <ul>
                @foreach($package->lessons as $lesson)
                    <li>{{ $lesson->title }} – {{ $lesson->duration ?? 'Onbekend' }} minuten</li>
                @endforeach
            </ul>
        @else
            <p>Er zijn nog geen lessen toegevoegd aan dit pakket.</p>
        @endif

        <a href="{{ url()->previous() }}">← Terug</a>
    </div>
@endsection
