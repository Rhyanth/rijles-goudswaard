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
            <img src="{{ asset('images/logo.svg') }}" alt="Rijschool logo" class="h-10 w-auto">
            <span class="text-lg font-semibold">Rijschool</span>
        </a>
    </div>
</header>

<main>
    <!-- Hero -->
    <section class="bg-gradient-to-r from-white to-slate-50">
        <div class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">Leer rijden met vertrouwen</h1>
                <p class="mt-4 text-lg text-slate-600">Persoonlijke instructeurs, flexibele tijden en op maat gemaakte lespakketten.</p>
            </div>
            <div class="hidden lg:block">
                <img src="{{ asset('images/hero-driving.svg') }}" alt="Rijinstructie" class="w-full h-auto rounded-2xl shadow-lg">
            </div>
        </div>
    </section>

    <!-- Services -->
    <section id="diensten" class="max-w-7xl mx-auto px-6 py-12">
        <h2 class="text-2xl font-semibold mb-6">Onze diensten</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $service)
                <article class="bg-white rounded-2xl shadow-sm p-6 flex flex-col hover:shadow-md transition">
                    <div class="flex items-start gap-4">
                        <div class="flex-none w-14 h-14 rounded-lg bg-slate-100 grid place-items-center text-xl font-semibold text-slate-700">
                            @if($service->icon)
                                <img src="{{ asset($service->icon) }}" alt="{{ $service->name }}" class="w-10 h-10 object-contain">
                            @else
                                {{ strtoupper(substr($service->name,0,1)) }}
                            @endif
                        </div>

                        <div class="flex-1">
                            <h3 class="text-lg font-semibold">{{ $service->name }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $service->description }}</p>
                        </div>

                        @if($service->price)
                            <div class="text-right flex-none">
                                <div class="text-sm text-slate-500">Vanaf</div>
                                <div class="text-lg font-semibold">&euro;{{ number_format($service->price, 2, ',', '.') }}</div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-6 flex items-center justify-between">
                        <a href="#" class="text-sm font-medium">Lees meer</a>
                        <a href="#contact" class="inline-flex items-center px-3 py-2 rounded-lg border text-sm">Boek proefles</a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</main>

<footer class="text-center py-6 text-sm text-slate-500">
    &copy; {{ date('Y') }} Rijschool — Alle rechten voorbehouden
</footer>

</body>
</html>
