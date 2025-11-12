<?php

namespace App\Http\Controllers;

use App\Models\LessonPackage;
use Illuminate\Http\Request;

class LessonPackageController extends Controller
{
    /**
     * Toon een overzicht van alle lesson packages.
     */
    public function index()
    {
        // Haal alle pakketten op, eventueel gesorteerd op populariteit of aanmaakdatum
        $packages = LessonPackage::withCount('lessons')
            ->orderBy('is_popular', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(12); // 12 pakketten per pagina

        return view('lesson-packages.index', compact('packages'));
    }

    /**
     * Toon een specifiek lesson package.
     */
    public function show(LessonPackage $package)
    {
        // Laad alle lessen bij dit pakket
        $package->load('lessons');

        return view('lesson-packages.show', compact('package'));
    }
}
