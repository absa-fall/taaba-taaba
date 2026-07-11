@extends('layouts.admin')

@section('title', 'Nouveau compte - Admin')

@section('content')

    <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 hover:text-gray-900">← Retour</a>

    <h1 class="text-2xl font-bold text-gray-900 mt-4 mb-6">Nouveau compte administrateur</h1>

    <form action="{{ route('admin.users.store') }}" method="POST" class="bg-white border border-gray-200 rounded p-6 space-y-4 max-w-lg">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            <p class="text-xs text-gray-400 mt-1">L'email sera automatiquement enregistré en minuscules.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
            <input type="password" name="password" required
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            <p class="text-xs text-gray-400 mt-1">8 caractères minimum, avec majuscule, minuscule, chiffre et symbole.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" required
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
        </div>

        <button type="submit" class="bg-gray-900 text-white px-6 py-3 rounded text-sm">Créer le compte</button>
    </form>

@endsection