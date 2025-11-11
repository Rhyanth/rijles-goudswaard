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

       return view('layouts.service', compact('services'));
    }
}
