<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Route;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::withCount('routes')->get();
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        $routes = Route::all();
        return view('admin.packages.create', compact('routes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'routes' => 'required|array|min:1',
            'routes.*' => 'exists:routes,id',
        ]);

        $package = Package::create([
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
        ]);

        $package->routes()->attach($data['routes']);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Pakket succesvol aangemaakt!');
    }

    public function edit(Package $package)
    {
        $routes = Route::all();
        $package->load('routes');
        return view('admin.packages.edit', compact('package', 'routes'));
    }

    public function update(Request $request, Package $package)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'routes' => 'required|array|min:1',
            'routes.*' => 'exists:routes,id',
        ]);

        $package->update([
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
        ]);

        $package->routes()->sync($data['routes']);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Pakket succesvol bijgewerkt!');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->route('admin.packages.index')
            ->with('success', 'Pakket succesvol verwijderd!');
    }
}
