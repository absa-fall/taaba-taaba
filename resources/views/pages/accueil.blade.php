@extends('layouts.public')

@section('title', 'Taaba Taaba - Accueil')

@section('content')

    <section class="max-w-6xl mx-auto px-4 py-16 text-center">
        <h1 class="text-3xl md:text-4xl font-bold text-taaba-navy">Petit à petit, l'oiseau fait son nid</h1>
        <p class="mt-4 text-gray-600 max-w-2xl mx-auto">
            L'incubateur Taaba Taaba accompagne les jeunes entrepreneurs, chercheurs, étudiants et porteurs de projets engagés dans le développement durable et l'innovation sociale.
        </p>
        <div class="mt-8 flex justify-center gap-4">
            <a href="{{ route('appels.index') }}" class="bg-taaba-blue hover:bg-taaba-light text-white px-6 py-3 rounded text-sm transition">Voir les appels à projets</a>
            <a href="{{ route('apropos') }}" class="border border-taaba-navy text-taaba-navy hover:bg-taaba-navy hover:text-white px-6 py-3 rounded text-sm transition">En savoir plus</a>
        </div>
    </section>

    @if ($programmes->count())
    <section class="max-w-6xl mx-auto px-4 py-12">
        <h2 class="text-2xl font-bold text-taaba-navy mb-6">Nos programmes</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach ($programmes as $programme)
                <a href="{{ route('programmes.show', $programme->slug) }}" class="border border-gray-200 rounded p-5 hover:border-taaba-blue transition">
                    <p class="font-semibold text-taaba-navy">{{ $programme->titre }}</p>
                    <p class="text-sm text-gray-600 mt-2">{{ Str::limit($programme->description, 100) }}</p>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    @if ($projets->count())
    <section class="max-w-6xl mx-auto px-4 py-12">
        <h2 class="text-2xl font-bold text-taaba-navy mb-6">Projets incubés</h2>
        <div class="grid md:grid-cols-2 gap-6">
            @foreach ($projets as $projet)
                <div class="border border-gray-200 rounded p-5">
                    <p class="font-semibold text-taaba-navy">{{ $projet->nom_projet }}</p>
                    <p class="text-sm text-gray-500">Porté par {{ $projet->porteur }}</p>
                    <p class="text-sm text-gray-600 mt-2">{{ Str::limit($projet->description, 120) }}</p>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    @if ($actualites->count())
    <section class="max-w-6xl mx-auto px-4 py-12">
        <h2 class="text-2xl font-bold text-taaba-navy mb-6">Actualités récentes</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach ($actualites as $actualite)
                <a href="{{ route('actualites.show', $actualite->slug) }}" class="border border-gray-200 rounded p-5 hover:border-taaba-blue transition">
                    <p class="font-semibold text-taaba-navy">{{ $actualite->titre }}</p>
                    <p class="text-sm text-gray-500 mt-1">{{ $actualite->publie_le?->format('d/m/Y') }}</p>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    @if ($partenaires->count())
    <section class="max-w-6xl mx-auto px-4 py-12">
        <h2 class="text-2xl font-bold text-taaba-navy mb-6">Nos partenaires</h2>
        <div class="flex flex-wrap gap-8 items-center">
            @foreach ($partenaires as $partenaire)
                <div class="text-sm text-gray-700">{{ $partenaire->nom }}</div>
            @endforeach
        </div>
    </section>
    @endif

@endsection