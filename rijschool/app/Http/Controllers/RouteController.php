<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    // Voor klanten/users
    public function index()
    {
        $routes = Route::paginate(8);
        return view('user.dashboard', compact('routes'));
    }

    public function show(Route $route)
    {
        return view('user.routes.show', compact('route'));
    }

    public function byCity($city)
    {
        $routes = Route::where('city', $city)->get();
        return view('routes.city', compact('routes', 'city'));
    }
}
