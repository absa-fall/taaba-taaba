@extends('layouts.admin')

@section('title', 'Modifier projet incubé - Admin')

@section('content')

    <a href="{{ route('admin.projets-incubes.index') }}" class="text-sm text-gray-500 hover:text-gray-900">← Retour</a>

    <h1 class="text-2xl font-bold text-gray-900 mt-4 mb-6">Modifier le projet</h1>

    <form action="{{ route('admin.projets-incubes.update', $projet) }}" method="POST" enctype="multipart/form-data" class="bg-white border border-gray-200 rounded p-6 space-y-4 max-w-2xl">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom du projet</label>
            <input type="text" name="nom_projet" value="{{ old('nom_projet', $projet->nom_projet) }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Porteur du projet</label>
            <input type="text" name="porteur" value="{{ old('porteur', $projet->porteur) }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Secteur</label>
            <input type="text" name="secteur" value="{{ old('secteur', $projet->secteur) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="5" required
                      class="w-full border border-gray-300 rounded px-3 py-2 text-sm">{{ old('description', $projet->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Témoignage</label>
            <textarea name="temoignage" rows="3"
                      class="w-full border border-gray-300 rounded px-3 py-2 text-sm">{{ old('temoignage', $projet->temoignage) }}</textarea>
        </div>

        @if ($projet->image)
            <div>
                <p class="text-sm text-gray-500 mb-1">Image actuelle :</p>
                <img src="{{ Storage::url($projet->image) }}" class="h-24 rounded border border-gray-200">
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Changer l'image</label>
            <input type="file" name="image" accept="image/*"
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <button type="submit" class="bg-gray-900 text-white px-6 py-3 rounded text-sm">Mettre à jour</button>
    </form>

@endsection