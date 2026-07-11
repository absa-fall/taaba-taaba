<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Models\MessageContact;
use App\Models\Actualite;
use App\Models\Evenement;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'candidatures' => Candidature::count(),
            'candidatures_en_attente' => Candidature::where('statut', 'recue')->count(),
            'messages' => MessageContact::where('lu', false)->count(),
            'actualites' => Actualite::count(),
            'evenements' => Evenement::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}