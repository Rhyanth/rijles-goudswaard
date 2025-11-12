<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin — Proeflessen</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 font-sans">

<header class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
        <a href="/" class="text-xl font-bold">Admin — Proeflessen</a>
    </div>
</header>

<main class="max-w-7xl mx-auto px-6 py-12">
    <h1 class="text-3xl font-bold mb-6">Alle proeflessen</h1>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($trialLessons->isEmpty())
        <p class="text-slate-600">Er zijn momenteel geen proeflessen geboekt.</p>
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

                            <!-- Update Form -->
                            <form action="{{ route('adminproefles.update', $lesson->id) }}" method="POST">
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

                            <!-- Delete Form -->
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
</main>

<footer class="text-center py-6 text-sm text-slate-500">
    &copy; {{ date('Y') }} goudswaard — Alle rechten voorbehouden
</footer>

</body>
</html>
