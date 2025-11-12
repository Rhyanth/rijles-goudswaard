<?php

namespace App\Http\Controllers;

use App\Models\TrialLesson;
use App\Http\Requests\StoreTrialLessonRequest;

class TrialLessonController extends Controller
{
    /**
     * Admin: toon overzicht van alle proeflessen
     */
    public function index()
    {
        $trialLessons = TrialLesson::all();
        return view('layouts.admin_trailLesson', compact('trialLessons'));
    }

    /**
     * Bezoekers: toon formulier voor proefles boeken
     */
    public function create()
    {
        return view('layouts.trailLesson');
    }

    /**
     * Bezoekers: sla proefles op
     */
    public function store(StoreTrialLessonRequest $request)
    {
        TrialLesson::create($request->validated());

        return redirect()->route('proefles.create')
            ->with('success', 'Bedankt! Je proefles is succesvol geboekt.');
    }

    /**
     * Admin: update een proefles inline vanaf overzichtspagina
     */
    public function update(StoreTrialLessonRequest $request, TrialLesson $adminproefle)
    {
        $adminproefle->update($request->validated());

        return redirect()->route('adminproefles.index')
            ->with('success', 'Proefles succesvol bijgewerkt!');
    }

    /**
     * Admin: verwijder proefles vanaf overzichtspagina
     */
    public function destroy(TrialLesson $adminproefle)
    {
        $adminproefle->delete();

        return redirect()->route('adminproefles.index')
            ->with('success', 'Proefles succesvol verwijderd!');
    }
}
