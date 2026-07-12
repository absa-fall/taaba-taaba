@extends('layouts.public')

@section('title', $programme->titre . ' - Taaba Taaba')

@section('content')

    <section class="max-w-3xl mx-auto px-4 py-16">
        <p class="text-xs uppercase text-taaba-blue font-semibold mb-2">{{ $programme->type }}</p>
        <h1 class="text-3xl font-bold text-taaba-navy mb-6">{{ $programme->titre }}</h1>
        <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $programme->description }}</div>

        <a href="{{ route('programmes.index') }}" class="inline-block mt-8 text-sm text-taaba-blue hover:text-taaba-navy">← Retour aux programmes</a>
    </section>

@endsection