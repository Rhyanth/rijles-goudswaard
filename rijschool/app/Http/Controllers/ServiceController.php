<?php

namespace App\Http\Controllers;

use App\Models\Service;

class ServiceController extends Controller
{
    /**
     * Toon overzicht van alle diensten
     */
    public function index()
    {
        $services = Service::orderBy('name')->get();

        // Let op: jouw view staat in resources/views/layouts/index.blade.php
        return view('layouts.index', compact('services'));
    }
}
