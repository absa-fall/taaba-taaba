@extends('layouts.admin')

@section('title', 'Actualités - Admin')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Actualités</h1>
        <a href="{{ route('admin.actualites.create') }}" class="bg-gray-900 text-white px-4 py-2 rounded text-sm">+ Nouvelle actualité</a>
    </div>

    <div class="bg-white border border-gray-200 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Titre</th>
                    <th class="px-4 py-3">Publié le</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($actualites as $actualite)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $actualite->titre }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $actualite->publie_le?->format('d/m/Y') ?? '—' }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('admin.actualites.edit', $actualite) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form action="{{ route('admin.actualites.destroy', $actualite) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette actualité ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-gray-400">Aucune actualité pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $actualites->links() }}
    </div>

@endsection