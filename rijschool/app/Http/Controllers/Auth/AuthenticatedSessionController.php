<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Authenticeer de gebruiker
        $request->authenticate();

        // Regenereer de sessie ter beveiliging tegen session fixation attacks
        $request->session()->regenerate();

        // Check of de gebruiker van de checkout kwam
        $wasCheckingOut = session()->pull('checkout_intended');

        // Als ze van de checkout kwamen en er items in het winkelmandje zitten,
        // stuur ze terug naar checkout om de aankoop te voltooien
        if ($wasCheckingOut && !empty(session()->get('cart', []))) {
            return redirect()->route('cart.checkout');
        }

        // Anders, normale redirect op basis van rol
        if (auth()->user()->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        } else {
            return redirect()->intended(route('user.packages'));
        }
    }
    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
