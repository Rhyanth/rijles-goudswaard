@extends('layouts.app')

@section('content')
    <div class="container my-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1>{{ $package->name }}</h1>
                    @if($package->is_popular)
                        <span class="badge bg-success">⭐ Populair pakket</span>
                    @endif
                </div>

                <p>{{ $package->description }}</p>

                <p><strong>Prijs:</strong> €{{ number_format($package->price,2) }}</p>
                <p><strong>Niveau:</strong> {{ $package->level ?? 'Niet opgegeven' }}</p>
                <p><strong>Aantal lessen:</strong> {{ $package->lessons->count() }}</p>

                <hr>

                <h3>Lessen in dit pakket</h3>
                @if($package->lessons->count() > 0)
                    <ul class="list-group">
                        @foreach($package->lessons as $lesson)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $lesson->title }}</strong>
                                    <span class="text-muted">({{ $lesson->duration ?? 'Onbekend' }} min)</span>
                                </div>
                                <a href="#" class="btn btn-outline-primary btn-sm">Bekijk les</a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="alert alert-info mt-3">Er zijn nog geen lessen toegevoegd aan dit pakket.</div>
                @endif

                <a href="{{ route('lesson-packages.index') }}" class="btn btn-outline-secondary mt-4">← Terug</a>
            </div>
        </div>
    </div>
@endsection
