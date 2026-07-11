<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use Illuminate\Http\Request;

class CandidatureController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'appel_a_projet_id' => 'nullable|exists:appel_a_projets,id',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'required|string|max:20',
            'nom_projet' => 'required|string|max:255',
            'description_projet' => 'required|string',
            'dossier_projet' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'cv' => 'nullable|file|mimes:pdf,doc,docx|max:5120'],
            [
    'email.required' => 'L\'email est obligatoire.',
    'email.email' => 'L\'email doit être une adresse valide.',
    'email.lowercase' => 'L\'email doit être écrit en minuscules.',
]);

        if ($request->hasFile('dossier_projet')) {
            $validated['dossier_projet'] = $request->file('dossier_projet')->store('candidatures/dossiers', 'public');
        }

        if ($request->hasFile('cv')) {
            $validated['cv'] = $request->file('cv')->store('candidatures/cv', 'public');
        }

        Candidature::create($validated);

        return back()->with('success', 'Votre candidature a bien été envoyée ! Nous vous contacterons bientôt.');
    }
}