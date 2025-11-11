<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    /**
     * Toon admin pagina met formulier en video-overzicht
     */
    public function index()
    {
        $videos = Video::all();
        return view('layouts.addVideoadmin', compact('videos'));
    }

    /**
     * Toon formulier voor video toevoegen
     */
    public function create()
    {
        return view('layouts.addVideoadmin');
    }

    /**
     * Sla een nieuwe video op
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'youtube_url' => ['required','url','regex:/^(https?\:\/\/)?(www\.youtube\.com|youtu\.?be)\/.+$/'],
        ]);

        Video::create($request->only('title','description','youtube_url'));

        return redirect()->route('videos.index')->with('success', 'Video toegevoegd!');
    }

    /**
     * Formulier voor video bewerken
     */
    public function edit(Video $video)
    {
        $videos = Video::all();
        return view('layouts.addVideoadmin', compact('video','videos'));
    }

    /**
     * Update video
     */
    public function update(Request $request, Video $video)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'youtube_url' => ['required','url','regex:/^(https?\:\/\/)?(www\.youtube\.com|youtu\.?be)\/.+$/'],
        ]);

        $video->update($request->only('title','description','youtube_url'));

        return redirect()->route('videos.index')->with('success', 'Video bijgewerkt!');
    }

    /**
     * Verwijder video
     */
    public function destroy(Video $video)
    {
        $video->delete();
        return redirect()->route('videos')->with('success', 'Video verwijderd!');
    }

    /**
     * Klantenpagina: alle video's tonen
     */
    public function showAll()
    {
        $videos = Video::all();
        return view('layouts.videos', compact('videos'));
    }
}
