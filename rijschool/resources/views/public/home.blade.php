@extends('layouts.layoutpublic')

@section('title', 'Home')

@section('content')
    <div class="flex flex-col md:flex-row items-center justify-between px-12 py-20 bg-blue-50">
        <div class="max-w-xl">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                Exam Routes & Learning Platform
            </h1>
            <p class="text-lg text-gray-600 mb-8">
                Learn, practice, and prepare for your driving exam with our interactive platform and route guides.
            </p>
            <a href="#" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                Choose your package
            </a>
        </div>
        <div class="mt-10 md:mt-0 md:ml-12">
            <img src="{{ asset('img/Logo-Rijschool-Goudswaard-Wit.png') }}" alt="Don't crash"
                 class="rounded-2xl shadow-lg max-w-md">
        </div>
    </div>


    <!-- Learning Platform Section -->
    <section class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="p-6 border rounded-2xl shadow-sm hover:shadow-md transition">
                    <h3 class="text-xl font-semibold mb-4">Learning to navigate roundabouts</h3>
                    <img src="{{ asset('img/OIP.webp') }}" class="rounded-lg mb-4 w-full h-64 object-cover"
                         alt="Roundabout">
                    <p class="text-gray-600">Watch our animation video explaining the safest way to take
                        roundabouts.</p>
                </div>
                <div class="p-6 border rounded-2xl shadow-sm hover:shadow-md transition">
                    <h3 class="text-xl font-semibold mb-4">Practicing parking maneuvers</h3>
                    <img src="{{ asset('img/examenroute.png') }}" class="rounded-lg mb-4 w-full h-64 object-cover"
                         alt="Parking">
                    <p class="text-gray-600">Step-by-step guide and video tutorials to master parallel and reverse
                        parking.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Section -->
    <section class="py-20 bg-blue-50">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-8 text-gray-800">Watch How Our Platform Works</h2>
            <div class="aspect-w-16 aspect-h-9 rounded-2xl overflow-hidden shadow-lg">
                <iframe width="560" height="315" src="https://www.youtube.com/embed/_s3RflnYyAw?si=me0w4YNPbZx8ijII"
                        title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>
    </section>
@endsection
