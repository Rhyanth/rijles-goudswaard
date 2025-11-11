<?php

namespace App\Http\Controllers;

use App\Models\LessonPackage;
use Illuminate\Http\Request;

class LessonPackageController extends Controller
{
    /**
     * Show a specific lesson package.
     */
    public function show(LessonPackage $package)
    {
        // Laad alle lessen bij dit pakket
        $package->load('lessons');

        return view('lesson-packages.show', compact('package'));
    }
}
