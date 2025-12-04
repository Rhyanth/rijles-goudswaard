<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Voeg een pakket toe aan het winkelmandje
     *
     * Het winkelmandje wordt opgeslagen in de sessie als een array van package IDs.
     * We gebruiken de sessie omdat bezoekers nog geen account hebben op dit punt.
     */
    public function add(Package $package)
    {
        $cart = session()->get('cart', []);

        if (!in_array($package->id, $cart)) {
            $cart[] = $package->id;
            session()->put('cart', $cart);

            // Debug: log naar de Laravel log file
            \Log::info('Cart updated', ['cart' => $cart, 'package_added' => $package->id]);

            return redirect()->back()->with('success', $package->name . ' is toegevoegd aan je winkelmandje!');
        }

        return redirect()->back()->with('info', $package->name . ' zit al in je winkelmandje.');
    }
    /**
     * Verwijder een pakket uit het winkelmandje
     */
    public function remove($packageId)
    {
        // Haal het winkelmandje op
        $cart = session()->get('cart', []);

        // Verwijder het opgegeven package ID uit de array
        $cart = array_filter($cart, function($id) use ($packageId) {
            return $id != $packageId;
        });

        // Herindex de array zodat de keys weer oplopend zijn (0, 1, 2, etc)
        $cart = array_values($cart);

        // Sla het bijgewerkte winkelmandje op
        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Pakket verwijderd uit je winkelmandje.');
    }

    /**
     * Toon het winkelmandje
     */
    public function show()
    {
        // Haal de package IDs op uit de sessie
        $cartIds = session()->get('cart', []);

        // Haal de volledige package objecten op uit de database
        // We doen dit zodat we alle informatie hebben (naam, prijs, beschrijving, etc)
        $packages = Package::whereIn('id', $cartIds)->with('routes')->get();

        // Bereken de totaalprijs door alle prijzen bij elkaar op te tellen
        $total = $packages->sum('price');

        return view('cart.index', compact('packages', 'total'));
    }/**
 * Toon de checkout pagina waar gebruikers hun aankoop kunnen bevestigen
 *
 * Deze methode controleert eerst of de gebruiker is ingelogd.
 * Als dat niet het geval is, sturen we ze naar de login pagina met
 * een intended redirect zodat ze na het inloggen automatisch terugkomen.
 */
    public function checkout()
    {
        $cartIds = session()->get('cart', []);

        if (empty($cartIds)) {
            return redirect()->route('home')
                ->with('info', 'Je winkelmandje is leeg. Voeg eerst pakketten toe voordat je kunt afrekenen.');
        }

        // Als gebruiker niet is ingelogd, bewaar de bedoeling om te checkout
        // en stuur naar de auth gateway
        if (!auth()->check()) {
            session()->put('checkout_intended', true);
            return redirect()->route('cart.auth-gateway');
        }

        // Gebruiker is ingelogd, toon de normale checkout pagina
        $packages = Package::whereIn('id', $cartIds)->with('routes')->get();
        $total = $packages->sum('price');

        return view('cart.checkout', compact('packages', 'total'));
    }
    public function purchase(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Je moet ingelogd zijn om een aankoop te doen.');
        }

        $cartIds = session()->get('cart', []);

        if (empty($cartIds)) {
            return redirect()->route('home')
                ->with('info', 'Je winkelmandje is leeg. Voeg eerst pakketten toe.');
        }

        $packages = Package::whereIn('id', $cartIds)->get();

        if ($packages->isEmpty()) {
            return redirect()->route('home')
                ->with('error', 'De geselecteerde pakketten zijn niet meer beschikbaar.');
        }

        $user = auth()->user();

        try {
            \DB::beginTransaction();

            $newlyPurchased = [];

            foreach ($packages as $package) {
                if (!$user->packages->contains($package->id)) {
                    $user->packages()->attach($package->id, [
                        'purchased_at' => now()
                    ]);
                    // Houd bij welke pakketten nieuw zijn voor een betere melding
                    $newlyPurchased[] = $package->name;
                }
            }

            \DB::commit();

            session()->forget('cart');

            // Maak een uitgebreide succesbericht die specifiek vertelt wat ze hebben gekocht
            $packageNames = implode(', ', $newlyPurchased);
            $routeCount = $packages->sum(function($package) {
                return $package->routes->count();
            });

            $successMessage = count($newlyPurchased) > 0
                ? "🎉 Gefeliciteerd! Je hebt succesvol {$packageNames} gekocht. Je hebt nu toegang tot {$routeCount} oefenroutes. Begin direct met leren!"
                : "Je had deze pakketten al in je bezit. Bekijk ze hieronder.";

            // Stuur naar de user packages pagina (dit is waar ze hun pakketten zien)
            return redirect()->route('user.packages')
                ->with('success', $successMessage);

        } catch (\Exception $e) {
            \DB::rollback();
            \Log::error('Purchase failed: ' . $e->getMessage());

            return redirect()->route('cart.checkout')
                ->with('error', 'Er is iets misgegaan bij het verwerken van je bestelling. Probeer het opnieuw of neem contact op met support.');
        }
    }
    public function authGateway()
    {
        // Als de gebruiker al is ingelogd, stuur direct door naar checkout
        if (auth()->check()) {
            return redirect()->route('cart.checkout');
        }

        // Haal winkelmandje info op om te laten zien wat ze gaan kopen
        $cartIds = session()->get('cart', []);
        $packages = Package::whereIn('id', $cartIds)->with('routes')->get();
        $total = $packages->sum('price');

        return view('cart.auth-gateway', compact('packages', 'total'));
    }
}
