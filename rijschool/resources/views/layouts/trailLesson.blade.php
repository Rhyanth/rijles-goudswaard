<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Boek proefles — Rijschool</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 font-sans">

<header class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
        <a href="/" class="flex items-center gap-3">
            <img src="{{ asset('images/rijschoolLogo.jpg') }}" alt="Rijschool logo" class="h-10 w-auto">
        </a>
    </div>
</header>

<main class="max-w-5xl mx-auto px-6 py-12">

    <!-- Boekingsformulier -->
    <section class="mb-12">
        <h1 class="text-3xl font-bold mb-6 text-center">Boek je proefles</h1>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('triallessons.store') }}"
            class="bg-white p-8 rounded-2xl shadow-md border border-slate-200 mb-12">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="first_name" class="block text-sm font-medium text-slate-700">Voornaam *</label>
                    <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}"
                        class="mt-1 w-full border border-slate-300 rounded-lg p-2 focus:ring-blue-900 focus:border-blue-900">
                    @error('first_name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="last_name" class="block text-sm font-medium text-slate-700">Achternaam *</label>
                    <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}"
                        class="mt-1 w-full border border-slate-300 rounded-lg p-2 focus:ring-blue-900 focus:border-blue-900">
                    @error('last_name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">E-mailadres *</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                        class="mt-1 w-full border border-slate-300 rounded-lg p-2 focus:ring-blue-900 focus:border-blue-900">
                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700">Telefoonnummer *</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                        class="mt-1 w-full border border-slate-300 rounded-lg p-2 focus:ring-blue-900 focus:border-blue-900">
                    @error('phone')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="birth_date" class="block text-sm font-medium text-slate-700">Geboortedatum *</label>
                    <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date') }}"
                        class="mt-1 w-full border border-slate-300 rounded-lg p-2 focus:ring-blue-900 focus:border-blue-900">
                    @error('birth_date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="preferred_date" class="block text-sm font-medium text-slate-700">Gewenste datum *</label>
                    <input type="datetime-local" name="preferred_date" id="preferred_date" value="{{ old('preferred_date') }}"
                        class="mt-1 w-full border border-slate-300 rounded-lg p-2 focus:ring-blue-900 focus:border-blue-900">
                    @error('preferred_date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6">
                <label for="notes" class="block text-sm font-medium text-slate-700">Opmerkingen</label>
                <textarea name="notes" id="notes" rows="4"
                    class="mt-1 w-full border border-slate-300 rounded-lg p-2 focus:ring-blue-900 focus:border-blue-900">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-8">
                <button type="submit"
                    class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-blue-900 text-white font-medium 
                           hover:bg-blue-800 transition duration-300">
                    Verstuur aanvraag
                </button>
            </div>
        </form>
    </section>

    <!-- Admin overzicht -->
    @auth
        <section>
            <h2 class="text-2xl font-bold mb-6 text-center">Overzicht van alle proeflessen</h2>
            @if($trialLessons->isEmpty())
                <p class="text-slate-600 text-center">Er zijn momenteel geen proeflessen.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border rounded-lg shadow-sm">
                        <thead class="bg-blue-900 text-white">
                            <tr>
                                <th class="px-4 py-2">#</th>
                                <th class="px-4 py-2">Naam</th>
                                <th class="px-4 py-2">E-mail</th>
                                <th class="px-4 py-2">Telefoon</th>
                                <th class="px-4 py-2">Geboortedatum</th>
                                <th class="px-4 py-2">Gewenste datum</th>
                                <th class="px-4 py-2">Opmerkingen</th>
                                <th class="px-4 py-2">Acties</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($trialLessons as $lesson)
                                <tr class="border-t hover:bg-slate-50">
                                    <td class="px-4 py-2">{{ $lesson->id }}</td>

                                    <form action="{{ route('adminproefles.update', $lesson->id) }}" method="POST" class="w-full flex flex-wrap gap-2 items-center">
                                        @csrf
                                        @method('PUT')
                                        <td class="px-4 py-2">
                                            <input type="text" name="first_name" value="{{ $lesson->first_name }}" class="border rounded px-2 py-1 w-24">
                                            <input type="text" name="last_name" value="{{ $lesson->last_name }}" class="border rounded px-2 py-1 w-24">
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="email" name="email" value="{{ $lesson->email }}" class="border rounded px-2 py-1 w-36">
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="text" name="phone" value="{{ $lesson->phone }}" class="border rounded px-2 py-1 w-28">
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="date" name="birth_date" value="{{ $lesson->birth_date }}" class="border rounded px-2 py-1 w-36">
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="datetime-local" name="preferred_date" value="{{ \Carbon\Carbon::parse($lesson->preferred_date)->format('Y-m-d\TH:i') }}" class="border rounded px-2 py-1 w-44">
                                        </td>
                                        <td class="px-4 py-2">
                                            <input type="text" name="notes" value="{{ $lesson->notes }}" class="border rounded px-2 py-1 w-48">
                                        </td>
                                        <td class="px-4 py-2 flex gap-2">
                                            <button type="submit" class="px-3 py-1 bg-blue-900 text-white rounded hover:bg-blue-800 transition">
                                                Opslaan
                                            </button>
                                    </form>

                                    <form action="{{ route('adminproefles.destroy', $lesson->id) }}" method="POST" onsubmit="return confirm('Weet je zeker dat je deze proefles wilt verwijderen?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                            Verwijder
                                        </button>
                                    </form>
                                        </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endauth
</main>

<footer class="text-center py-6 text-sm text-slate-500">
    &copy; {{ date('Y') }} goudswaard — Alle rechten voorbehouden
</footer>

</body>
</html>
