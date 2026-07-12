@extends('layouts.public')

@section('title', 'Projets incubés - Taaba Taaba')

@section('content')

    <section class="max-w-6xl mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold text-taaba-navy mb-8">Projets incubés</h1>

        <div class="grid md:grid-cols-2 gap-6">
            @forelse ($projets as $projet)
                <div class="border border-gray-200 rounded p-5">
                    <p class="font-semibold text-taaba-navy">{{ $projet->nom_projet }}</p>
                    <p class="text-sm text-gray-500">Porté par {{ $projet->porteur }}</p>
                    @if ($projet->secteur)
                        <p class="text-xs uppercase text-taaba-blue font-semibold mt-1">{{ $projet->secteur }}</p>
                    @endif
                    <p class="text-sm text-gray-600 mt-3">{{ $projet->description }}</p>
                    @if ($projet->temoignage)
                        <p class="text-sm text-gray-700 italic mt-3 border-l-2 border-taaba-blue pl-3">"{{ $projet->temoignage }}"</p>
                    @endif
                </div>
            @empty
                <p class="text-gray-500">Aucun projet incubé pour le moment.</p>
            @endforelse
        </div>
    </section>

@endsection