<!doctype html>
<html lang="nl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Onze diensten — Rijschool</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-900 font-sans">

    <header class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('images/rijschoolLogo.jpg') }}" alt="Rijschool logo" class="h-10 w-auto">
            </a>

            {{-- Breeze login/registratie navigatie --}}
            <nav class="flex items-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-blue-900 hover:underline">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-slate-600 hover:text-red-600 transition">
                            Uitloggen
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-blue-900 hover:underline">
                        Inloggen
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-blue-900 text-blue-900 text-sm font-medium 
                                   hover:bg-blue-900 hover:text-white transition duration-300">
                        Registreren
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        <!-- Hero -->
        <section class="bg-gradient-to-r from-white to-slate-50">
            <div class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                <div>
                    <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">Leer rijden met vertrouwen</h1>
                    <p class="mt-4 text-lg text-slate-600">
                        Persoonlijke instructeurs, flexibele tijden en op maat gemaakte lespakketten.
                    </p>
                </div>
                <div class="hidden lg:block">
                    <img src="{{ asset('images/rhyanslagen.webp') }}" alt="Rijinstructie"
                        class="w-full h-auto rounded-2xl shadow-lg">
                </div>
            </div>
        </section>

        <!-- Services -->
        <section id="diensten" class="max-w-7xl mx-auto px-6 py-12">
            <h2 class="text-2xl font-semibold mb-6">Onze diensten</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($services as $service)
                            <article
                                class="bg-white rounded-2xl border-2 border-blue-900/10 shadow-sm p-6 flex flex-col 
                                           hover:border-blue-900 hover:shadow-lg hover:scale-[1.02] transition duration-300 ease-out">

                                <div class="flex items-start gap-4">
                                    <div
                                        class="flex-none w-14 h-14 rounded-lg bg-slate-100 grid place-items-center text-xl font-semibold text-slate-700">
                                        @if($service->icon)
                                            <img src="{{ asset($service->icon) }}" alt="{{ $service->name }}"
                                                class="w-10 h-10 object-contain">
                                        @else
                                            {{ strtoupper(substr($service->name, 0, 1)) }}
                                        @endif
                                    </div>

                                    <div class="flex-1">
                                        <h3 class="text-lg font-semibold">{{ $service->name }}</h3>
                                        <p class="mt-1 text-sm text-slate-500">{{ $service->description }}</p>
                                    </div>

                                    @if($service->price)
                                        <div class="text-right flex-none">
                                            <div class="text-sm text-slate-500">Vanaf</div>
                                            <div class="text-lg font-semibold text-blue-900">
                                                &euro;{{ number_format($service->price, 2, ',', '.') }}
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-6 flex items-center justify-between">
                                    <button type="button" class="text-sm font-medium text-blue-900 hover:underline open-modal"
                                        data-name="{{ $service->name }}" data-description="{{ $service->description }}"
                                        data-price="&euro;{{ number_format($service->price, 2, ',', '.') }}">
                                        Lees meer
                                    </button>

                                    <a href="{{ route('triallessons.create') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-blue-900 text-blue-900 text-sm font-medium 
                      hover:bg-blue-900 hover:text-white transition duration-300">
                                        Boek proefles
                                    </a>

                                </div>
                            </article>
                @endforeach
            </div>
        </section>
    </main>

    <!-- Modal -->
    <div id="serviceModal"
        class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 transition-opacity duration-300 ease-in-out">
        <div class="bg-white rounded-2xl max-w-lg w-full mx-4 p-6 relative shadow-xl">
            <button id="closeModal"
                class="absolute top-3 right-3 text-slate-500 hover:text-slate-800 text-xl">&times;</button>
            <h3 id="modalTitle" class="text-2xl font-semibold mb-4"></h3>
            <p id="modalDescription" class="text-slate-600 mb-4"></p>
            <p id="modalPrice" class="font-semibold text-blue-900"></p>
        </div>
    </div>

    <footer class="text-center py-6 text-sm text-slate-500">
        &copy; {{ date('Y') }} goudswaard — Alle rechten voorbehouden
    </footer>


</body>

</html>