<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pakket;
use Illuminate\Http\Request;

class LessonPackageController extends Controller
{
    public function index()
    {
        $pakketten = Pakket::all();
        return view('admin.pakketten.index', compact('pakketten'));
    }

    public function create()
    {
        return view('admin.pakketten.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        Pakket::create($data);
        return redirect()->route('admin.pakketten.index')->with('success', 'Pakket aangemaakt.');
    }

    public function edit(Pakket $pakket)
    {
        return view('admin.pakketten.edit', compact('pakket'));
    }

    public function update(Request $request, Pakket $pakket)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $pakket->update($data);
        return redirect()->route('admin.pakketten.index')->with('success', 'Pakket bijgewerkt.');
    }

    public function destroy(Pakket $pakket)
    {
        $pakket->delete();
        return redirect()->route('admin.pakketten.index')->with('success', 'Pakket verwijderd.');
    }
}
