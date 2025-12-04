<?php

namespace App\Http\Controllers;

use App\Models\TrialLesson;
use App\Http\Requests\StoreTrialLessonRequest;

class TrialLessonController extends Controller
{
    /**
     * ADMIN:
     * Toon overzicht van alle proeflessen (adminpagina /adminproefles)
     */
    public function index()
    {
        $trialLessons = TrialLesson::orderBy('id', 'desc')->get();

        return view('layouts.admin_trailLesson', compact('trialLessons'));
    }

    /**
     * BEZOEKERS + ADMIN:
     * Toon proeflesformulier.
     * Admins zien ook een overzicht van alle proeflessen op deze pagina.
     */
    public function create()
    {
        // Zorg dat $trialLessons altijd bestaat, anders geeft Blade errors.
        $trialLessons = auth()->check()
            ? TrialLesson::orderBy('id', 'desc')->get()
            : collect(); // lege collectie voor niet-ingelogde gebruikers

        return view('layouts.trailLesson', compact('trialLessons'));
    }

    /**
     * BEZOEKERS:
     * Sla de proeflesaanvraag op.
     */
    public function store(StoreTrialLessonRequest $request)
    {
        TrialLesson::create($request->validated());

        return redirect()
            ->route('proefles.create')
            ->with('success', 'Bedankt! Je proefles is succesvol geboekt.');
    }

    /**
     * ADMIN:
     * Bewerk een proefles inline via de admin-proefles tabel.
     */
    public function update(StoreTrialLessonRequest $request, TrialLesson $adminproefle)
    {
        $adminproefle->update($request->validated());

        return redirect()
            ->route('adminproefles.index')
            ->with('success', 'Proefles succesvol bijgewerkt!');
    }

    /**
     * ADMIN:
     * Verwijder een proefles.
     */
    public function destroy(TrialLesson $adminproefle)
    {
        $adminproefle->delete();

        return redirect()
            ->route('adminproefles.index')
            ->with('success', 'Proefles succesvol verwijderd!');
    }
}
