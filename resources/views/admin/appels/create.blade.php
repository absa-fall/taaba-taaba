@extends('layouts.admin')

@section('title', 'Nouvel appel à projets - Admin')

@section('content')

    <a href="{{ route('admin.appels-a-projets.index') }}" class="text-sm text-gray-500 hover:text-gray-900">← Retour</a>

    <h1 class="text-2xl font-bold text-gray-900 mt-4 mb-6">Nouvel appel à projets</h1>

    <form action="{{ route('admin.appels-a-projets.store') }}" method="POST" class="bg-white border border-gray-200 rounded p-6 space-y-4 max-w-2xl">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Titre</label>
            <input type="text" name="titre" value="{{ old('titre') }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="6" required
                      class="w-full border border-gray-300 rounded px-3 py-2 text-sm">{{ old('description') }}</textarea>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                <input type="date" name="date_debut" value="{{ old('date_debut') }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date limite</label>
                <input type="date" name="date_limite" value="{{ old('date_limite') }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="actif" id="actif" checked class="rounded border-gray-300">
            <label for="actif" class="text-sm text-gray-700">Actif (visible sur le site)</label>
        </div>

        <button type="submit" class="bg-gray-900 text-white px-6 py-3 rounded text-sm">Créer</button>
    </form>

@endsection