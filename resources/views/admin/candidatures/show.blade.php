@extends('layouts.admin')

@section('title', 'Candidature - Admin')

@section('content')

    <a href="{{ route('admin.candidatures.index') }}" class="text-sm text-gray-500 hover:text-gray-900">← Retour</a>

    <div class="bg-white border border-gray-200 rounded p-6 mt-4">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-xl font-bold text-gray-900">{{ $candidature->prenom }} {{ $candidature->nom }}</h1>
                <p class="text-sm text-gray-500">{{ $candidature->email }} — {{ $candidature->telephone }}</p>
            </div>

            <form action="{{ route('admin.candidatures.statut', $candidature) }}" method="POST" class="flex items-center gap-2">
                @csrf
                @method('PATCH')
                <select name="statut" class="border border-gray-300 rounded px-3 py-2 text-sm">
                    <option value="recue" @selected($candidature->statut === 'recue')>Reçue</option>
                    <option value="en_cours" @selected($candidature->statut === 'en_cours')>En cours</option>
                    <option value="acceptee" @selected($candidature->statut === 'acceptee')>Acceptée</option>
                    <option value="refusee" @selected($candidature->statut === 'refusee')>Refusée</option>
                </select>
                <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded text-sm">Mettre à jour</button>
            </form>
        </div>

        <div class="mt-6 border-t border-gray-100 pt-6">
            <p class="text-sm font-medium text-gray-700">Projet : {{ $candidature->nom_projet }}</p>
            @if ($candidature->appelAProjet)
                <p class="text-xs text-gray-400 mt-1">Appel à projets : {{ $candidature->appelAProjet->titre }}</p>
            @endif
            <p class="text-gray-700 mt-3 whitespace-pre-line">{{ $candidature->description_projet }}</p>
        </div>

        <div class="mt-6 border-t border-gray-100 pt-6 flex gap-4">
            @if ($candidature->dossier_projet)
                <a href="{{ Storage::url($candidature->dossier_projet) }}" target="_blank" class="text-sm text-blue-600 hover:underline">📄 Dossier projet</a>
            @endif
            @if ($candidature->cv)
                <a href="{{ Storage::url($candidature->cv) }}" target="_blank" class="text-sm text-blue-600 hover:underline">📄 CV</a>
            @endif
        </div>

        <div class="mt-6 border-t border-gray-100 pt-6">
            <form action="{{ route('admin.candidatures.destroy', $candidature) }}" method="POST" onsubmit="return confirm('Supprimer cette candidature ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm text-red-600 hover:underline">Supprimer cette candidature</button>
            </form>
        </div>
    </div>

@endsection