@extends('layouts.admin')

@section('title', 'Modifier programme - Admin')

@section('content')

    <a href="{{ route('admin.programmes.index') }}" class="text-sm text-gray-500 hover:text-gray-900">← Retour</a>

    <h1 class="text-2xl font-bold text-gray-900 mt-4 mb-6">Modifier le programme</h1>

    <form action="{{ route('admin.programmes.update', $programme) }}" method="POST" enctype="multipart/form-data" class="bg-white border border-gray-200 rounded p-6 space-y-4 max-w-2xl">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Titre</label>
            <input type="text" name="titre" value="{{ old('titre', $programme->titre) }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
            <select name="type" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                <option value="incubation" @selected($programme->type === 'incubation')>Incubation</option>
                <option value="accompagnement" @selected($programme->type === 'accompagnement')>Accompagnement</option>
                <option value="formation" @selected($programme->type === 'formation')>Formation</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="6" required
                      class="w-full border border-gray-300 rounded px-3 py-2 text-sm">{{ old('description', $programme->description) }}</textarea>
        </div>

        @if ($programme->image)
            <div>
                <p class="text-sm text-gray-500 mb-1">Image actuelle :</p>
                <img src="{{ Storage::url($programme->image) }}" class="h-24 rounded border border-gray-200">
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Changer l'image</label>
            <input type="file" name="image" accept="image/*"
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="actif" id="actif" @checked($programme->actif) class="rounded border-gray-300">
            <label for="actif" class="text-sm text-gray-700">Programme actif (visible sur le site)</label>
        </div>

        <button type="submit" class="bg-gray-900 text-white px-6 py-3 rounded text-sm">Mettre à jour</button>
    </form>

@endsection