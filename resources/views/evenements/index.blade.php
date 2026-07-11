@extends('layouts.public')

@section('title', 'Événements - Taaba Taaba')

@section('content')

    <section class="max-w-6xl mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Événements</h1>

        <div class="space-y-4">
            @forelse ($evenements as $evenement)
                <div class="border border-gray-200 rounded p-5 flex justify-between items-start">
                    <div>
                        <p class="font-semibold text-gray-900">{{ $evenement->titre }}</p>
                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($evenement->description, 150) }}</p>
                        @if ($evenement->lieu)
                            <p class="text-xs text-gray-400 mt-2">📍 {{ $evenement->lieu }}</p>
                        @endif
                    </div>
                    <p class="text-sm text-gray-500 whitespace-nowrap ml-4">
                        {{ \Carbon\Carbon::parse($evenement->date_debut)->format('d/m/Y H:i') }}
                    </p>
                </div>
            @empty
                <p class="text-gray-500">Aucun événement prévu pour le moment.</p>
            @endforelse
        </div>
    </section>

@endsection