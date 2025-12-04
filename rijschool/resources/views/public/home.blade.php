@extends('layouts.layoutpublic')

@section('content')
    <div class="min-h-screen">

        <!-- Hero Sectie -->
        <div class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 text-white overflow-hidden">            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                            Exam Routes & Learning Platform
                        </h1>
                        <p class="text-xl md:text-2xl text-blue-100 mb-8">
                            Learn, practice, and prepare for your driving exam with our interactive platform and route guides.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('tarieven') }}"
                               class="inline-block bg-white text-teal-600 px-8 py-4 rounded-lg text-lg font-semibold hover:bg-gray-100 transition shadow-lg text-center">
                                Choose your package
                            </a>
                            <a href="{{ route('about') }}"
                               class="inline-block bg-transparent border-2 border-white text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-white hover:text-teal-600 transition text-center">
                                Learn More
                            </a>
                        </div>
                    </div>
                    <div class="hidden lg:block">
                        <img src="{{ asset('img/Auto-Arona-kopie-e1707229380905.png') }}"
                             alt="Rijschool Goudswaard"
                             class="w-full max-w-md mx-auto">
                    </div>
                </div>
            </div>
            <!-- Decoratieve wave -->
            <div class="absolute bottom-0 left-0 right-0">
                <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 85C1200 90 1320 90 1380 90L1440 90V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#F9FAFB"/>
                </svg>
            </div>
        </div>

        <!-- Features Sectie -->
        <div class="bg-gray-50 py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-900 mb-4">
                        Why Choose Our Platform?
                    </h2>
                    <p class="text-xl text-gray-600">
                        Everything you need to succeed in your driving exam
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-8">

                    <!-- Feature 1 -->
                    <div class="bg-white rounded-xl shadow-lg p-8 hover:shadow-xl transition-shadow">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Interactive Route Maps</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Practice with detailed, interactive maps of real exam routes. Know exactly what to expect on exam day.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white rounded-xl shadow-lg p-8 hover:shadow-xl transition-shadow">
                        <div class="w-16 h-16 bg-gradient-to-br from-teal-500 to-teal-600 rounded-lg flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Comprehensive Learning</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Access study materials, video tutorials, and practice questions all in one place.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-white rounded-xl shadow-lg p-8 hover:shadow-xl transition-shadow">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Learn at Your Own Pace</h3>
                        <p class="text-gray-600 leading-relaxed">
                            24/7 access means you can study whenever and wherever suits you best. Mobile-friendly too!
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="bg-white rounded-xl shadow-lg p-8 hover:shadow-xl transition-shadow">
                        <div class="w-16 h-16 bg-gradient-to-br from-teal-500 to-teal-600 rounded-lg flex items-center justify-center mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Proven Success Rate</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Join thousands of students who have successfully passed their driving exam using our platform.
                        </p>
                    </div>

                </div>
            </div>
        </div>

        <!-- Popular Packages Preview -->
        <div class="bg-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-gray-900 mb-4">
                        Popular Learning Packages
                    </h2>
                    <p class="text-xl text-gray-600">
                        Choose the package that fits your needs
                    </p>
                </div>

                <!-- Toon eerste 3 pakketten als preview -->
                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($packages->take(3) as $package)
                        <div class="bg-gradient-to-br from-gray-50 to-white border border-gray-200 rounded-xl p-8 hover:shadow-xl transition-all hover:scale-105">
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ $package->name }}</h3>
                            <div class="text-4xl font-bold text-teal-600 mb-4">
                                €{{ number_format($package->price, 2, ',', '.') }}
                            </div>
                            <p class="text-gray-600 mb-6">
                                {{ Str::limit($package->description, 80) }}
                            </p>
                            <div class="mb-6">
                                <p class="text-sm font-semibold text-gray-700 mb-2">Includes:</p>
                                <ul class="space-y-2">
                                    <li class="flex items-center text-sm text-gray-600">
                                        <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        {{ $package->routes->count() }} practice routes
                                    </li>
                                    <li class="flex items-center text-sm text-gray-600">
                                        <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Lifetime access
                                    </li>
                                </ul>
                            </div>
                            <form action="{{ route('cart.add', $package) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-teal-600 text-white py-3 rounded-lg font-semibold hover:bg-teal-700 transition">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('tarieven') }}"
                       class="inline-block bg-blue-600 text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-blue-700 transition shadow-lg">
                        View All Packages
                    </a>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="bg-gradient-to-r from-teal-600 to-blue-600 py-20">
            <div class="max-w-4xl mx-auto text-center px-4">
                <h2 class="text-4xl font-bold text-white mb-6">
                    Ready to Start Learning?
                </h2>
                <p class="text-xl text-blue-100 mb-8">
                    Join thousands of successful students and start your journey today!
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('tarieven') }}"
                       class="inline-block bg-white text-teal-600 px-8 py-4 rounded-lg text-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                        Browse Packages
                    </a>
                    <a href="{{ route('contact') }}"
                       class="inline-block bg-transparent border-2 border-white text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-white hover:text-teal-600 transition">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>

    </div>
@endsection
