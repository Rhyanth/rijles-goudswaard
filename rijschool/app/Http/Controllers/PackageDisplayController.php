<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageDisplayController extends Controller
{
    /**
     * Toon de homepage met hero sectie en intro
     *
     * Deze methode haalt alle beschikbare pakketten op uit de database,
     * laadt voor elk pakket ook de bijbehorende routes in (eager loading),
     * en stuurt deze data door naar de homepage view.
     */
    public function home()
    {
        // Haal alle pakketten op en laad meteen de bijbehorende routes
        // Dit voorkomt het "N+1 query probleem"
        $packages = Package::with('routes')->get();

        // Stuur de pakketten door naar de homepage view
        return view('public.home', compact('packages'));
    }

    /**
     * Toon de tarieven/pakketten overzichtspagina
     *
     * Haalt dezelfde data op als home(), maar toont een andere view
     * die zich focust op het overzicht van alle pakketten
     */
    public function tarieven()
    {
        // Haal alle pakketten op met routes
        $packages = Package::with('routes')->get();

        // Stuur naar de tarieven view
        return view('public.tarieven', compact('packages'));
    }

    /**
     * Legacy method - kan verwijderd worden als deze nergens meer gebruikt wordt
     * We houden 'm nu voor backwards compatibility
     */
    public function index()
    {
        // Redirect naar de nieuwe home method
        return $this->home();
    }
}
