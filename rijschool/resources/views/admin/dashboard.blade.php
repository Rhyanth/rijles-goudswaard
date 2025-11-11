@extends('layouts.app') {{-- of gebruik 'layouts.admin' als je een aparte admin layout hebt --}}

@section('title', 'Admin Dashboard')

@section('content')
    <div class="container mt-5">
        <h1 class="mb-4">Welkom op het Admin Dashboard</h1>

        {{-- Statistieken voorbeeld --}}
        <div class="row">
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Gebruikers</h5>
                        <p class="display-6">{{ $userCount ?? 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Pakketten</h5>
                        <p class="display-6">{{ $packageCount ?? 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Lessen</h5>
                        <p class="display-6">{{ $lessonCount ?? 0 }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Actieve Gebruikers</h5>
                        <p class="display-6">{{ $activeUsers ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel voorbeeld --}}
        <div class="mt-5">
            <h3>Laatste activiteiten</h3>
            <table class="table table-striped mt-3">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Gebruiker</th>
                    <th>Actie</th>
                    <th>Datum</th>
                </tr>
                </thead>
                <tbody>
                @forelse($activities ?? [] as $activity)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $activity->user->name ?? 'Onbekend' }}</td>
                        <td>{{ $activity->description }}</td>
                        <td>{{ $activity->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Nog geen activiteiten gevonden.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
