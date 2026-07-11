@extends('layouts.admin')

@section('title', 'Partenaires - Admin')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Partenaires</h1>
        <a href="{{ route('admin.partenaires.create') }}" class="bg-gray-900 text-white px-4 py-2 rounded text-sm">+ Nouveau partenaire</a>
    </div>

    <div class="bg-white border border-gray-200 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Site web</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($partenaires as $partenaire)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $partenaire->nom }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $partenaire->site_web ?? '—' }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('admin.partenaires.edit', $partenaire) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form action="{{ route('admin.partenaires.destroy', $partenaire) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce partenaire ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-gray-400">Aucun partenaire pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $partenaires->links() }}</div>

@endsection