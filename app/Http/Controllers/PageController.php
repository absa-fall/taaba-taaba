<?php

namespace App\Http\Controllers;

use App\Models\Programme;
use App\Models\Actualite;
use App\Models\ProjetIncube;
use App\Models\Partenaire;

class PageController extends Controller
{
    public function accueil()
    {
        $programmes = Programme::where('actif', true)->take(3)->get();
        $actualites = Actualite::latest('publie_le')->take(3)->get();
        $projets = ProjetIncube::latest()->take(4)->get();
        $partenaires = Partenaire::all();

        return view('pages.accueil', compact('programmes', 'actualites', 'projets', 'partenaires'));
    }

    public function apropos()
    {
        return view('pages.apropos');
    }

    public function faq()
    {
        return view('pages.faq');
    }
}