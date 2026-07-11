<?php

namespace App\Http\Controllers;

use App\Models\Programme;

class ProgrammeController extends Controller
{
    public function index()
    {
        $programmes = Programme::where('actif', true)->get();
        return view('programmes.index', compact('programmes'));
    }

    public function show($slug)
    {
        $programme = Programme::where('slug', $slug)->firstOrFail();
        return view('programmes.show', compact('programme'));
    }
}