@extends('layouts.public')

@section('title', $actualite->titre . ' - Taaba Taaba')

@section('content')

    <section class="max-w-3xl mx-auto px-4 py-16">
        <p class="text-sm text-gray-400 mb-2">{{ $actualite->publie_le?->format('d/m/Y') }}</p>
        <h1 class="text-3xl font-bold text-taaba-navy mb-6">{{ $actualite->titre }}</h1>
        <div class="text-gray-700 leading-relaxed">{!! nl2br(e($actualite->contenu)) !!}</div>

        <a href="{{ route('actualites.index') }}" class="inline-block mt-8 text-sm text-taaba-blue hover:text-taaba-navy">← Retour aux actualités</a>
    </section>

@endsection