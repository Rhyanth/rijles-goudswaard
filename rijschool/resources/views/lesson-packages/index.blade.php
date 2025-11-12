@extends('layouts.app')

@section('content')
    <main class="max-w-7xl mx-auto px-6 py-12">

        <h1 class="text-4xl font-bold mb-8">Onze lespakketten</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($packages as $package)
                <article class="bg-white rounded-2xl border-2 border-blue-900/10 shadow-sm p-6 flex flex-col
                             hover:border-blue-900 hover:shadow-lg hover:scale-[1.02] transition duration-300 ease-out">

                    <div class="flex-1">
                        <h2 class="text-xl font-semibold">{{ $package->name }}</h2>
                        <p class="mt-2 text-sm text-slate-500">{{ $package->description }}</p>
                    </div>

                    <div class="mt-4 flex justify-between items-center">
                        <div class="text-lg font-bold text-blue-900">
                            €{{ number_format($package->price, 2, ',', '.') }}
                        </div>

                        <a href="{{ route('lesson-packages.show', $package->id) }}"
                           class="inline-flex items-center px-3 py-2 rounded-lg border border-blue-900 text-blue-900 text-sm font-medium
                              hover:bg-blue-900 hover:text-white transition duration-300">
                            Bekijk pakket
                        </a>
                    </div>

                    @if($package->is_popular)
                        <span class="mt-3 inline-block bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">
                        ⭐ Populair
                    </span>
                    @endif
                </article>
            @endforeach
        </div>

        {{-- Paginering --}}
        <div class="mt-8">
            {{ $packages->links() }}
        </div>

    </main>
@endsection
