<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjetIncube;
use Illuminate\Http\Request;

class ProjetIncubeController extends Controller
{
    public function index()
    {
        $projets = ProjetIncube::latest()->paginate(15);
        return view('admin.projets.index', compact('projets'));
    }

    public function create()
    {
        return view('admin.projets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_projet' => 'required|string|max:255',
            'porteur' => 'required|string|max:255',
            'description' => 'required|string',
            'temoignage' => 'nullable|string',
            'secteur' => 'nullable|string|max:100',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('projets', 'public');
        }

        ProjetIncube::create($validated);

        return redirect()->route('admin.projets-incubes.index')->with('success', 'Projet créé.');
    }

    public function edit(ProjetIncube $projetIncube)
    {
        return view('admin.projets.edit', ['projet' => $projetIncube]);
    }

    public function update(Request $request, ProjetIncube $projetIncube)
    {
        $validated = $request->validate([
            'nom_projet' => 'required|string|max:255',
            'porteur' => 'required|string|max:255',
            'description' => 'required|string',
            'temoignage' => 'nullable|string',
            'secteur' => 'nullable|string|max:100',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('projets', 'public');
        }

        $projetIncube->update($validated);

        return redirect()->route('admin.projets-incubes.index')->with('success', 'Projet mis à jour.');
    }

    public function destroy(ProjetIncube $projetIncube)
    {
        $projetIncube->delete();
        return redirect()->route('admin.projets-incubes.index')->with('success', 'Projet supprimé.');
    }
}