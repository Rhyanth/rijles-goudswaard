<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * Controleer of de ingelogde gebruiker een van de toegestane rollen heeft.
     * Als de gebruiker geen rol heeft of niet de juiste rol heeft,
     * krijgen ze een 403 foutmelding.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Check of er een ingelogde gebruiker is
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Haal de rol van de gebruiker op
        $userRole = auth()->user()->role;

        // Als de gebruiker geen rol heeft, blokkeer dan toegang
        if (!$userRole) {
            abort(403, 'Je account heeft geen toegangsrechten. Neem contact op met een beheerder.');
        }

        // Check of de rol van de gebruiker in de lijst van toegestane rollen staat
        if (!in_array($userRole, $roles)) {
            abort(403, 'Je hebt niet de juiste rechten om deze pagina te bekijken.');
        }

        // Als alles goed is, ga door naar de volgende stap
        return $next($request);
    }
}
