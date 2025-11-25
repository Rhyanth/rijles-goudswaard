<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Route;

class AdminRouteController extends Controller
{
    public function index()
    {
        $routes = Route::paginate(10);
        return view('admin.routes.index', compact('routes'));
    }

    public function create()
    {
        return view('admin.routes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'description' => 'nullable|string',
            'difficulty' => 'nullable|string',
        ]);

        Route::create($data);
        return redirect()->route('admin.routes.index')->with('success', 'Route aangemaakt.');
    }

    public function edit(Route $route)
    {
        return view('admin.routes.edit', compact('route'));
    }

    public function update(Request $request, Route $route)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'description' => 'nullable|string',
            'difficulty' => 'nullable|string',
        ]);

        $route->update($data);
        return redirect()->route('admin.routes.index')->with('success', 'Route bijgewerkt.');
    }

    public function destroy(Route $route)
    {
        $route->delete();
        return redirect()->route('admin.routes.index')->with('success', 'Route verwijderd.');
    }

}
