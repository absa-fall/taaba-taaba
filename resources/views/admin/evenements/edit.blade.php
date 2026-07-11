@extends('layouts.admin')

@section('title', 'Modifier événement - Admin')

@section('content')

    <a href="{{ route('admin.evenements.index') }}" class="text-sm text-gray-500 hover:text-gray-900">← Retour</a>

    <h1 class="text-2xl font-bold text-gray-900 mt-4 mb-6">Modifier l'événement</h1>

    <form action="{{ route('admin.evenements.update', $evenement) }}" method="POST" enctype="multipart/form-data" class="bg-white border border-gray-200 rounded p-6 space-y-4 max-w-2xl">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Titre</label>
            <input type="text" name="titre" value="{{ old('titre', $evenement->titre) }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="5" required
                      class="w-full border border-gray-300 rounded px-3 py-2 text-sm">{{ old('description', $evenement->description) }}</textarea>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date et heure de début</label>
                <input type="datetime-local" name="date_debut" value="{{ old('date_debut', \Carbon\Carbon::parse($evenement->date_debut)->format('Y-m-d\TH:i')) }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date et heure de fin</label>
                <input type="datetime-local" name="date_fin" value="{{ old('date_fin', $evenement->date_fin ? \Carbon\Carbon::parse($evenement->date_fin)->format('Y-m-d\TH:i') : '') }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Lieu</label>
            <input type="text" name="lieu" value="{{ old('lieu', $evenement->lieu) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        @if ($evenement->image)
            <div>
                <p class="text-sm text-gray-500 mb-1">Image actuelle :</p>
                <img src="{{ Storage::url($evenement->image) }}" class="h-24 rounded border border-gray-200">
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