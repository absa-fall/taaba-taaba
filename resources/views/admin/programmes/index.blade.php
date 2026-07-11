@extends('layouts.admin')

@section('title', 'Programmes - Admin')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Programmes</h1>
        <a href="{{ route('admin.programmes.create') }}" class="bg-gray-900 text-white px-4 py-2 rounded text-sm">+ Nouveau programme</a>
    </div>

    <div class="bg-white border border-gray-200 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Titre</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Actif</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($programmes as $programme)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $programme->titre }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $programme->type }}</td>
                        <td class="px-4 py-3">{{ $programme->actif ? 'Oui' : 'Non' }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('admin.programmes.edit', $programme) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form action="{{ route('admin.programmes.destroy', $programme) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce programme ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-400">Aucun programme pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $programmes->links() }}</div>

@endsection