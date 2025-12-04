@extends('layouts.layoutpublic')

@section('content')
    <div class="min-h-screen bg-gray-50">

        <!-- Hero sectie -->
        <div class="bg-gradient-to-r from-blue-600 to-teal-600 text-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h1 class="text-4xl md:text-5xl font-bold mb-6">
                        Over Rijschool Goudswaard
                    </h1>
                    <p class="text-xl md:text-2xl text-blue-100 max-w-3xl mx-auto">
                        Jouw betrouwbare partner voor een succesvolle rijles ervaring
                    </p>
                </div>
            </div>
        </div>

        <!-- Wie zijn wij sectie -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Wie Zijn Wij?</h2>
                    <p class="text-gray-700 text-lg leading-relaxed mb-4">
                        Rijschool Goudswaard is een moderne rijschool die zich richt op kwalitatief hoogstaand rijonderwijs.
                        Met jarenlange ervaring en een team van gediplomeerde instructeurs, helpen we onze leerlingen
                        op een veilige en effectieve manier hun rijbewijs te behalen.
                    </p>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Onze missie is om elke leerling met vertrouwen de weg op te laten gaan. We bieden niet alleen
                        praktische rijlessen, maar ook een uitgebreid online leerplatform met oefenroutes en studiemateriaal.
                    </p>
                </div>
                <div class="bg-gradient-to-br from-blue-100 to-teal-100 p-8 rounded-lg shadow-lg">
                    <div class="flex items-center justify-center h-64">
                        <img src="{{ asset('img/Logo-Rijschool-Goudswaard-Wit.png') }}" alt="Rijschool Goudswaard" class="h-32">
                    </div>
                </div>
            </div>
        </div>

        <!-- Onze Waarden -->
        <div class="bg-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Onze Waarden</h2>
                <div class="grid md:grid-cols-3 gap-8">

                    <!-- Waarde 1 -->
                    <div class="text-center p-6 bg-gray-50 rounded-lg">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 text-white rounded-full mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Veiligheid Voorop</h3>
                        <p class="text-gray-600">
                            Veiligheid staat bij ons altijd op nummer één. We leren je defensief rijden en bewust omgaan met verkeerssituaties.
                        </p>
                    </div>

                    <!-- Waarde 2 -->
                    <div class="text-center p-6 bg-gray-50 rounded-lg">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-teal-600 text-white rounded-full mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Persoonlijke Aandacht</h3>
                        <p class="text-gray-600">
                            Elke leerling is uniek. We passen onze lesmethode aan jouw leerstijl en tempo aan voor het beste resultaat.
                        </p>
                    </div>

                    <!-- Waarde 3 -->
                    <div class="text-center p-6 bg-gray-50 rounded-lg">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 text-white rounded-full mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Modern & Digitaal</h3>
                        <p class="text-gray-600">
                            Met ons online platform kun je overal en altijd oefenen met interactieve routes en studiemateriaal.
                        </p>
                    </div>

                </div>
            </div>
        </div>

        <!-- Waarom kiezen voor ons -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Waarom Rijschool Goudswaard?</h2>
            <div class="grid md:grid-cols-2 gap-6">

                <div class="flex items-start p-6 bg-white rounded-lg shadow-md">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-teal-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Hoog Slagingspercentage</h3>
                        <p class="text-gray-600">Onze leerlingen behalen bovengemiddelde resultaten dankzij onze bewezen lesmethode.</p>
                    </div>
                </div>

                <div class="flex items-start p-6 bg-white rounded-lg shadow-md">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-teal-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Ervaren Instructeurs</h3>
                        <p class="text-gray-600">Al onze instructeurs zijn WRM gecertificeerd en hebben jarenlange ervaring.</p>
                    </div>
                </div>

                <div class="flex items-start p-6 bg-white rounded-lg shadow-md">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-teal-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Flexibele Lestijden</h3>
                        <p class="text-gray-600">We plannen de lessen op tijden die jou uitkomen, ook 's avonds en in het weekend.</p>
                    </div>
                </div>

                <div class="flex items-start p-6 bg-white rounded-lg shadow-md">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-teal-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Online Leerplatform</h3>
                        <p class="text-gray-600">Toegang tot honderden oefenvragen, routes en instructievideos via ons digitale platform.</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Call to Action -->
        <div class="bg-gradient-to-r from-teal-600 to-blue-600 py-16">
            <div class="max-w-4xl mx-auto text-center px-4">
                <h2 class="text-3xl font-bold text-white mb-6">Klaar om te beginnen?</h2>
                <p class="text-xl text-blue-100 mb-8">
                    Kies een van onze pakketten en start vandaag nog met je rijlessen!
                </p>
                <a href="{{ route('tarieven') }}"
                   class="inline-block bg-white text-teal-600 px-8 py-4 rounded-lg text-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                    Bekijk Onze Pakketten
                </a>
            </div>
        </div>

    </div>
@endsection
