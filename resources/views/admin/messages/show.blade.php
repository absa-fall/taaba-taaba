@extends('layouts.admin')

@section('title', 'Message de contact - Admin')

@section('content')

    <a href="{{ route('admin.messages.index') }}" class="text-sm text-gray-500 hover:text-gray-900">← Retour</a>

    <div class="bg-white border border-gray-200 rounded p-6 mt-4 max-w-2xl">
        <h1 class="text-xl font-bold text-gray-900">{{ $message->sujet ?? 'Sans sujet' }}</h1>
        <p class="text-sm text-gray-500 mt-1">
            De : {{ $message->nom }} ({{ $message->email }})
        </p>
        <p class="text-xs text-gray-400">{{ $message->created_at->format('d/m/Y H:i') }}</p>

        <div class="text-gray-700 leading-relaxed mt-6 border-t border-gray-100 pt-6 whitespace-pre-line">
            {{ $message->message }}
        </div>

        <div class="mt-6 border-t border-gray-100 pt-6">
            <a href="mailto:{{ $message->email }}" class="text-sm text-blue-600 hover:underline">Répondre par email</a>
        </div>

        <div class="mt-4">
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Supprimer ce message ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm text-red-600 hover:underline">Supprimer ce message</button>
            </form>
        </div>
    </div>

@endsection