<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // Zorg ervoor dat nieuwe registraties standaard als 'user' worden aangemaakt
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Check of de gebruiker van de checkout kwam
        $wasCheckingOut = session()->pull('checkout_intended');

        // Als ze van de checkout kwamen en er items in het winkelmandje zitten,
        // stuur ze terug naar checkout om de aankoop te voltooien
        if ($wasCheckingOut && !empty(session()->get('cart', []))) {
            return redirect()->route('cart.checkout')
                ->with('info', 'Welkom! Rond je bestelling af om toegang te krijgen tot je pakketten.');
        }

        // Voor nieuwe gebruikers zonder checkout: stuur naar hun (lege) packages pagina
        // met een welkomstbericht
        return redirect()->route('user.packages')
            ->with('success', 'Welkom bij Rijschool Goudswaard! Je account is succesvol aangemaakt. Begin met het kopen van je eerste pakket om te starten met oefenen.');
    }
}
