@extends('layouts.admin')

@section('title', 'Nouveau projet incubé - Admin')

@section('content')

    <a href="{{ route('admin.projets-incubes.index') }}" class="text-sm text-gray-500 hover:text-gray-900">← Retour</a>

    <h1 class="text-2xl font-bold text-gray-900 mt-4 mb-6">Nouveau projet incubé</h1>

    <form action="{{ route('admin.projets-incubes.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-gray-200 rounded p-6 space-y-4 max-w-2xl">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom du projet</label>
            <input type="text" name="nom_projet" value="{{ old('nom_projet') }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Porteur du projet</label>
            <input type="text" name="porteur" value="{{ old('porteur') }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Secteur</label>
            <input type="text" name="secteur" value="{{ old('secteur') }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="5" required
                      class="w-full border border-gray-300 rounded px-3 py-2 text-sm">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Témoignage</label>
            <textarea name="temoignage" rows="3"
                      class="w-full border border-gray-300 rounded px-3 py-2 text-sm">{{ old('temoignage') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
            <input type="file" name="image" accept="image/*"
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <button type="submit" class="bg-gray-900 text-white px-6 py-3 rounded text-sm">Créer</button>
    </form>

@endsection