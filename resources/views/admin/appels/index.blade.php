@extends('layouts.admin')

@section('title', 'Appels à projets - Admin')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Appels à projets</h1>
        <a href="{{ route('admin.appels-a-projets.create') }}" class="bg-gray-900 text-white px-4 py-2 rounded text-sm">+ Nouvel appel</a>
    </div>

    <div class="bg-white border border-gray-200 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Titre</th>
                    <th class="px-4 py-3">Date limite</th>
                    <th class="px-4 py-3">Actif</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($appels as $appel)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $appel->titre }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ \Carbon\Carbon::parse($appel->date_limite)->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $appel->actif ? 'Oui' : 'Non' }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('admin.appels-a-projets.edit', $appel) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form action="{{ route('admin.appels-a-projets.destroy', $appel) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cet appel ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-400">Aucun appel à projets pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $appels->links() }}</div>

@endsection