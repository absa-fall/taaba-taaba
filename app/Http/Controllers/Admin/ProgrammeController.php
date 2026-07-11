<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Programme;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProgrammeController extends Controller
{
    public function index()
    {
        $programmes = Programme::latest()->paginate(15);
        return view('admin.programmes.index', compact('programmes'));
    }

    public function create()
    {
        return view('admin.programmes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|string|max:100',
            'image' => 'nullable|image|max:2048',
            'actif' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['titre']) . '-' . uniqid();
        $validated['actif'] = $request->has('actif');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('programmes', 'public');
        }

        Programme::create($validated);

        return redirect()->route('admin.programmes.index')->with('success', 'Programme créé.');
    }

    public function edit(Programme $programme)
    {
        return view('admin.programmes.edit', compact('programme'));
    }

    public function update(Request $request, Programme $programme)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|string|max:100',
            'image' => 'nullable|image|max:2048',
            'actif' => 'nullable|boolean',
        ]);

        $validated['actif'] = $request->has('actif');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('programmes', 'public');
        }

        $programme->update($validated);

        return redirect()->route('admin.programmes.index')->with('success', 'Programme mis à jour.');
    }

    public function destroy(Programme $programme)
    {
        $programme->delete();
        return redirect()->route('admin.programmes.index')->with('success', 'Programme supprimé.');
    }
}