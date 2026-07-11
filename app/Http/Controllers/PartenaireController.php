<?php

namespace App\Http\Controllers;

use App\Models\Partenaire;

class PartenaireController extends Controller
{
    public function index()
    {
        $partenaires = Partenaire::all();
        return view('partenaires.index', compact('partenaires'));
    }
}