@extends('layouts.admin')

@section('title', 'Projets incubés - Admin')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Projets incubés</h1>
        <a href="{{ route('admin.projets-incubes.create') }}" class="bg-gray-900 text-white px-4 py-2 rounded text-sm">+ Nouveau projet</a>
    </div>

    <div class="bg-white border border-gray-200 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Projet</th>
                    <th class="px-4 py-3">Porteur</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($projets as $projet)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $projet->nom_projet }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $projet->porteur }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('admin.projets-incubes.edit', $projet) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form action="{{ route('admin.projets-incubes.destroy', $projet) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce projet ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-gray-400">Aucun projet incubé pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $projets->links() }}</div>

@endsection