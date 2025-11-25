<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use App\Models\ExamRoute; // let op de nieuwe naam
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $routes = Route::all(); // haal alle routes op
        return view('dashboard', compact('routes'));
    }
}
