@extends('layouts.admin')

@section('title', 'Événements - Admin')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Événements</h1>
        <a href="{{ route('admin.evenements.create') }}" class="bg-gray-900 text-white px-4 py-2 rounded text-sm">+ Nouvel événement</a>
    </div>

    <div class="bg-white border border-gray-200 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Titre</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Lieu</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($evenements as $evenement)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $evenement->titre }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ \Carbon\Carbon::parse($evenement->date_debut)->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $evenement->lieu ?? '—' }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('admin.evenements.edit', $evenement) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form action="{{ route('admin.evenements.destroy', $evenement) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cet événement ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-400">Aucun événement pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $evenements->links() }}</div>

@endsection