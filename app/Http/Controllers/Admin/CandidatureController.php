<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use Illuminate\Http\Request;

class CandidatureController extends Controller
{
    public function index()
    {
        $candidatures = Candidature::with('appelAProjet')->latest()->paginate(15);
        return view('admin.candidatures.index', compact('candidatures'));
    }

    public function show(Candidature $candidature)
    {
        return view('admin.candidatures.show', compact('candidature'));
    }

    public function updateStatut(Request $request, Candidature $candidature)
    {
        $validated = $request->validate([
            'statut' => 'required|in:recue,en_cours,acceptee,refusee',
        ]);

        $candidature->update($validated);

        return back()->with('success', 'Statut mis à jour.');
    }

    public function destroy(Candidature $candidature)
    {
        $candidature->delete();
        return redirect()->route('admin.candidatures.index')->with('success', 'Candidature supprimée.');
    }
}