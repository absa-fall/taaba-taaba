@extends('layouts.admin')

@section('title', 'Tableau de bord - Admin')

@section('content')

    <h1 class="text-2xl font-bold text-gray-900 mb-6">Tableau de bord</h1>

    <div class="grid md:grid-cols-3 gap-4">
        <a href="{{ route('admin.candidatures.index') }}" class="bg-white border border-gray-200 rounded p-5">
            <p class="text-sm text-gray-500">Candidatures reçues</p>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['candidatures'] }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $stats['candidatures_en_attente'] }} en attente</p>
        </a>
        <a href="{{ route('admin.messages.index') }}" class="bg-white border border-gray-200 rounded p-5">
            <p class="text-sm text-gray-500">Messages non lus</p>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['messages'] }}</p>
        </a>
        <a href="{{ route('admin.actualites.index') }}" class="bg-white border border-gray-200 rounded p-5">
            <p class="text-sm text-gray-500">Actualités publiées</p>
            <p class="text-2xl font-bold text-gray-900">{{ $stats['actualites'] }}</p>
        </a>
    </div>

@endsection