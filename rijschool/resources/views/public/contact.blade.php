@extends('layouts.layoutpublic')

@section('content')
    <div class="min-h-screen bg-gray-50">

        <!-- Contact Info Bar (net als op de echte site) -->
        <div class="bg-gray-800 text-white py-3">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap justify-between items-center text-sm">
                    <div class="flex items-center mb-2 sm:mb-0">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        </svg>
                        <span>Burgemeester Zahnweg 35 3267 AB Goudswaard</span>
                    </div>
                    <div class="flex items-center mb-2 sm:mb-0">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <a href="tel:0627114998" class="hover:text-blue-300">06 - 27 114 998</a>
                    </div>
                    <div class="flex items-center mb-2 sm:mb-0">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <a href="mailto:info@rijschoolgoudswaard.nl" class="hover:text-blue-300">info@rijschoolgoudswaard.nl</a>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>08:00 tot 17:00 uur / 5 dagen</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hero Sectie -->
        <div class="bg-gradient-to-r from-blue-600 to-teal-600 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    Neem Contact Met Ons Op
                </h1>
                <p class="text-xl text-blue-100">
                    Heb je vragen? We helpen je graag verder!
                </p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid lg:grid-cols-2 gap-12">

                <!-- Contact Formulier -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Stuur ons een bericht</h2>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Naam -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Naam *
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                                   placeholder="Je volledige naam">
                            @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                E-mailadres *
                            </label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                                   placeholder="je@email.nl">
                            @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Telefoon -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                Telefoonnummer
                            </label>
                            <input type="tel"
                                   id="phone"
                                   name="phone"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                                   placeholder="06 - 12345678">
                        </div>

                        <!-- Onderwerp -->
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                                Onderwerp *
                            </label>
                            <select id="subject"
                                    name="subject"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                                <option value="">Kies een onderwerp</option>
                                <option value="algemene_vraag">Algemene vraag</option>
                                <option value="prijzen">Vraag over prijzen/tarieven</option>
                                <option value="inschrijven">Ik wil me inschrijven</option>
                                <option value="proefles">Proefles aanvragen</option>
                                <option value="planning">Vraag over planning</option>
                                <option value="anders">Anders</option>
                            </select>
                            @error('subject')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Bericht -->
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                Jouw bericht *
                            </label>
                            <textarea id="message"
                                      name="message"
                                      rows="5"
                                      required
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                                      placeholder="Typ hier je vraag of opmerking..."></textarea>
                            @error('message')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                                class="w-full bg-teal-600 text-white py-4 px-6 rounded-lg font-semibold hover:bg-teal-700 transition-colors shadow-lg flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            Verstuur Bericht
                        </button>
                    </form>
                </div>

                <!-- Contact Informatie & Kaart -->
                <div class="space-y-8">

                    <!-- Contact Cards -->
                    <div class="grid gap-6">

                        <!-- Adres -->
                        <div class="bg-white rounded-lg shadow-lg p-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="flex items-center justify-center w-12 h-12 bg-blue-100 text-blue-600 rounded-lg">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Bezoekadres</h3>
                                    <p class="text-gray-600">Burgemeester Zahnweg 35</p>
                                    <p class="text-gray-600">3267 AB Goudswaard</p>
                                </div>
                            </div>
                        </div>

                        <!-- Telefoon -->
                        <div class="bg-white rounded-lg shadow-lg p-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="flex items-center justify-center w-12 h-12 bg-teal-100 text-teal-600 rounded-lg">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Telefoon</h3>
                                    <a href="tel:0627114998" class="text-teal-600 hover:text-teal-700 font-medium">
                                        06 - 27 114 998
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="bg-white rounded-lg shadow-lg p-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="flex items-center justify-center w-12 h-12 bg-blue-100 text-blue-600 rounded-lg">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">E-mail</h3>
                                    <a href="mailto:info@rijschoolgoudswaard.nl" class="text-teal-600 hover:text-teal-700 font-medium break-all">
                                        info@rijschoolgoudswaard.nl
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Openingstijden -->
                        <div class="bg-white rounded-lg shadow-lg p-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="flex items-center justify-center w-12 h-12 bg-teal-100 text-teal-600 rounded-lg">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Bereikbaar</h3>
                                    <p class="text-gray-600">Maandag t/m vrijdag</p>
                                    <p class="text-gray-600">08:00 - 17:00 uur</p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Google Maps -->
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2456.789!2d4.2876!3d51.8089!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c43b7d8e8d8d8d%3A0x8d8d8d8d8d8d8d8d!2sBurgemeester%20Zahnweg%2035%2C%203267%20AB%20Goudswaard!5e0!3m2!1snl!2snl!4v1234567890"
                            width="100%"
                            height="300"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            class="w-full">
                        </iframe>
                    </div>

                </div>

            </div>
        </div>

        <!-- FAQ Sectie -->
        <div class="bg-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Veelgestelde Vragen</h2>
                <div class="grid md:grid-cols-2 gap-8">

                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Hoe snel krijg ik antwoord?</h3>
                        <p class="text-gray-600">We streven ernaar om binnen 24 uur te reageren op je bericht, vaak zelfs sneller!</p>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Kan ik langskomen voor een gesprek?</h3>
                        <p class="text-gray-600">Ja natuurlijk! Bel even van tevoren om een afspraak te maken, dan nemen we ruim de tijd voor je.</p>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Zijn de lessen ook in het weekend?</h3>
                        <p class="text-gray-600">We zijn bereikbaar van maandag t/m vrijdag. Lessen kunnen wel in overleg op andere tijden gepland worden.</p>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Bieden jullie ook proefles aan?</h3>
                        <p class="text-gray-600">Ja! Vraag via het formulier een proefles aan en we nemen contact met je op om een afspraak in te plannen.</p>
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection
