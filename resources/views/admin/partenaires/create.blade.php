@extends('layouts.admin')

@section('title', 'Nouveau partenaire - Admin')

@section('content')

    <a href="{{ route('admin.partenaires.index') }}" class="text-sm text-gray-500 hover:text-gray-900">← Retour</a>

    <h1 class="text-2xl font-bold text-gray-900 mt-4 mb-6">Nouveau partenaire</h1>

    <form action="{{ route('admin.partenaires.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-gray-200 rounded p-6 space-y-4 max-w-2xl">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
            <input type="text" name="nom" value="{{ old('nom') }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Site web</label>
            <input type="url" name="site_web" value="{{ old('site_web') }}" placeholder="https://..."
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Logo</label>
            <input type="file" name="logo" accept="image/*"
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <button type="submit" class="bg-gray-900 text-white px-6 py-3 rounded text-sm">Ajouter</button>
    </form>

@endsection