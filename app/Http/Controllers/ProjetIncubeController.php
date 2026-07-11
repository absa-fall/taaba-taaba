<?php

namespace App\Http\Controllers;

use App\Models\ProjetIncube;

class ProjetIncubeController extends Controller
{
    public function index()
    {
        $projets = ProjetIncube::latest()->get();
        return view('projets.index', compact('projets'));
    }
}