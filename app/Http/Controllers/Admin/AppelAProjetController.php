<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppelAProjet;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AppelAProjetController extends Controller
{
    public function index()
    {
        $appels = AppelAProjet::latest()->paginate(15);
        return view('admin.appels.index', compact('appels'));
    }

    public function create()
    {
        return view('admin.appels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'date_debut' => 'required|date',
            'date_limite' => 'required|date|after_or_equal:date_debut',
            'actif' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['titre']) . '-' . uniqid();
        $validated['actif'] = $request->has('actif');

        AppelAProjet::create($validated);

        return redirect()->route('admin.appels-a-projets.index')->with('success', 'Appel à projets créé.');
    }

    public function edit(AppelAProjet $appelAProjet)
    {
        return view('admin.appels.edit', ['appel' => $appelAProjet]);
    }

    public function update(Request $request, AppelAProjet $appelAProjet)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'date_debut' => 'required|date',
            'date_limite' => 'required|date|after_or_equal:date_debut',
            'actif' => 'nullable|boolean',
        ]);

        $validated['actif'] = $request->has('actif');

        $appelAProjet->update($validated);

        return redirect()->route('admin.appels-a-projets.index')->with('success', 'Appel à projets mis à jour.');
    }

    public function destroy(AppelAProjet $appelAProjet)
    {
        $appelAProjet->delete();
        return redirect()->route('admin.appels-a-projets.index')->with('success', 'Appel à projets supprimé.');
    }
}