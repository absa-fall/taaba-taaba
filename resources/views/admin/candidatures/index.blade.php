@extends('layouts.admin')

@section('title', 'Candidatures - Admin')

@section('content')

    <h1 class="text-2xl font-bold text-gray-900 mb-6">Candidatures</h1>

    <div class="bg-white border border-gray-200 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Candidat</th>
                    <th class="px-4 py-3">Projet</th>
                    <th class="px-4 py-3">Appel à projets</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($candidatures as $candidature)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-900">{{ $candidature->prenom }} {{ $candidature->nom }}</p>
                            <p class="text-xs text-gray-400">{{ $candidature->email }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $candidature->nom_projet }}</td>
                        <td class="px-4 py-3">{{ $candidature->appelAProjet?->titre ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span @class([
                                'text-xs px-2 py-1 rounded-full',
                                'bg-gray-100 text-gray-600' => $candidature->statut === 'recue',
                                'bg-blue-100 text-blue-700' => $candidature->statut === 'en_cours',
                                'bg-green-100 text-green-700' => $candidature->statut === 'acceptee',
                                'bg-red-100 text-red-700' => $candidature->statut === 'refusee',
                            ])>
                                {{ $candidature->statut }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ $candidature->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.candidatures.show', $candidature) }}" class="text-gray-600 hover:text-gray-900">Voir</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-400">Aucune candidature pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $candidatures->links() }}
    </div>

@endsection