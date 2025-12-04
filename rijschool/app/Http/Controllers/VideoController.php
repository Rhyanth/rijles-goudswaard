<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\Route;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::with('route')->orderBy('order')->paginate(15);
        $routes = Route::orderBy('name')->get();
        return view('admin.videos.index', compact('videos', 'routes'));
    }

    public function showAll()
    {
        $videos = Video::with('route')->orderBy('order')->paginate(15);
        return view('user.videos.index', compact('videos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'url' => 'required|url',
            'route_id' => 'nullable|exists:routes,id',
            'order' => 'nullable|integer|min:0',
        ]);

        Video::create($validated);
        return redirect()->route('admin.videos.index')->with('success', 'Video toegevoegd!');
    }

    public function update(Request $request, Video $video)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'url' => 'required|url',
            'route_id' => 'nullable|exists:routes,id',
            'order' => 'nullable|integer|min:0',
        ]);

        $video->update($validated);
        return redirect()->route('admin.videos.index')->with('success', 'Video bijgewerkt!');
    }

    public function destroy(Video $video)
    {
        $video->delete();
        return redirect()->route('admin.videos.index')->with('success', 'Video verwijderd!');
    }
}   