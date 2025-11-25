<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
<<<<<<< HEAD
            {{ __('Profile') }}
=======
            Mijn Profiel
>>>>>>> test1
        </h2>
    </x-slot>

    <div class="py-12">
<<<<<<< HEAD
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
=======
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Success message -->
                    @if (session('status'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                            Profiel succesvol bijgewerkt!
                        </div>
                    @endif

                    <!-- Profiel bewerken formulier -->
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <!-- Naam -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2" for="name">
                                Naam
                            </label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name', Auth::user()->name) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500">
                            @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2" for="email">
                                E-mail
                            </label>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   value="{{ old('email', Auth::user()->email) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500">
                            @error('email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Wachtwoord wijzigen -->
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2" for="password">
                                Nieuw wachtwoord
                            </label>
                            <input type="password"
                                   name="password"
                                   id="password"
                                   placeholder="Laat leeg als je wachtwoord niet wilt wijzigen"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500">
                            @error('password')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2" for="password_confirmation">
                                Bevestig wachtwoord
                            </label>
                            <input type="password"
                                   name="password_confirmation"
                                   id="password_confirmation"
                                   placeholder="Laat leeg als je wachtwoord niet wilt wijzigen"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500">
                        </div>

                        <!-- Opslaan knop -->
                        <button type="submit"
                                class="bg-teal-600 text-gray-600 px-6 py-2 rounded-lg hover:bg-teal-700 transition">
                            Gegevens opslaan
                        </button>
                    </form>

                    <!-- Account verwijderen (aparte sectie) -->
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h3 class="text-lg font-semibold text-red-600 mb-3">Gevaarlijke Zone</h3>
                        <p class="text-gray-600 mb-4">
                            Als je je account verwijdert, worden al je gegevens permanent gewist.
                        </p>

                        <form method="POST" action="{{ route('profile.destroy') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition"
                                    onclick="return confirm('Weet je zeker dat je je account wilt verwijderen? Dit kan niet ongedaan worden gemaakt!')">
                                Account verwijderen
                            </button>
                        </form>
                    </div>
>>>>>>> test1
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
