@extends('layouts.admin')

@section('title', 'Nouvelle actualité - Admin')

@section('content')

    <a href="{{ route('admin.actualites.index') }}" class="text-sm text-gray-500 hover:text-gray-900">← Retour</a>

    <h1 class="text-2xl font-bold text-gray-900 mt-4 mb-6">Nouvelle actualité</h1>

    <form action="{{ route('admin.actualites.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-gray-200 rounded p-6 space-y-4 max-w-2xl">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Titre</label>
            <input type="text" name="titre" value="{{ old('titre') }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Contenu</label>
            <textarea name="contenu" rows="8" required
                      class="w-full border border-gray-300 rounded px-3 py-2 text-sm">{{ old('contenu') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date de publication</label>
            <input type="date" name="publie_le" value="{{ old('publie_le') }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
            <input type="file" name="image" accept="image/*"
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <button type="submit" class="bg-gray-900 text-white px-6 py-3 rounded text-sm">Publier</button>
    </form>

@endsection