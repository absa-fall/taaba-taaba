<?php

namespace App\Http\Controllers;

use App\Models\AppelAProjet;

class AppelAProjetController extends Controller
{
    public function index()
    {
        $appels = AppelAProjet::where('actif', true)->orderBy('date_limite')->get();
        return view('appels.index', compact('appels'));
    }

    public function show($slug)
    {
        $appel = AppelAProjet::where('slug', $slug)->firstOrFail();
        return view('appels.show', compact('appel'));
    }
}