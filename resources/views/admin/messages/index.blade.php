@extends('layouts.admin')

@section('title', 'Messages de contact - Admin')

@section('content')

    <h1 class="text-2xl font-bold text-gray-900 mb-6">Messages de contact</h1>

    <div class="bg-white border border-gray-200 rounded overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3"></th>
                    <th class="px-4 py-3">Expéditeur</th>
                    <th class="px-4 py-3">Sujet</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($messages as $message)
                    <tr class="{{ $message->lu ? '' : 'bg-blue-50/40' }}">
                        <td class="px-4 py-3">
                            @unless ($message->lu)
                                <span class="w-2 h-2 rounded-full bg-blue-500 inline-block"></span>
                            @endunless
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-900">{{ $message->nom }}</p>
                            <p class="text-xs text-gray-400">{{ $message->email }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $message->sujet ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $message->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.messages.show', $message) }}" class="text-blue-600 hover:underline">Lire</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-400">Aucun message pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $messages->links() }}</div>

@endsection