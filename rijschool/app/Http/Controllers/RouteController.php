<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    // Voor klanten/users
//    public function index()
//    {
//        $routes = Route::paginate(8);
//        return view('user.dashboard', compact('routes'));
//    }

    public function show(Route $route)
    {
        return view('user.routes.show', compact('route'));
    }

    public function byCity($city)
    {
        $routes = Route::where('city', $city)->get();
        return view('routes.city', compact('routes', 'city'));
    }
    /**
     * Toon alle pakketten die de gebruiker heeft gekocht
     *
     * Deze methode haalt via de many-to-many relatie alle pakketten op
     * die aan de huidige gebruiker zijn gekoppeld in de package_user tabel.
     * Voor elk pakket laden we ook meteen alle routes erin via eager loading,
     * zodat we niet in een N+1 query probleem terechtkomen.
     */
    public function myPackages()
    {
        // Haal de ingelogde gebruiker op
        $user = auth()->user();

        // Haal alle pakketten van deze gebruiker op via de relatie die we eerder definieerden
        // De with('routes') zorgt ervoor dat we in één keer ook alle routes ophalen
        // Dit is veel efficiënter dan voor elk pakket apart de routes op te halen
        $packages = $user->packages()
            ->with('routes')
            ->withPivot('purchased_at')
            ->orderBy('package_user.purchased_at', 'desc')
            ->get();

        // Stuur de gebruiker naar de view met al hun pakketten
        return view('user.packages', compact('packages'));
    }
}
