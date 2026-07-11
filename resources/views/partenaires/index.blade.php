@extends('layouts.public')

@section('title', 'Partenaires - Taaba Taaba')

@section('content')

    <section class="max-w-6xl mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Nos partenaires</h1>

        <div class="grid md:grid-cols-4 gap-6">
            @forelse ($partenaires as $partenaire)
                <a href="{{ $partenaire->site_web ?? '#' }}" target="_blank" class="border border-gray-200 rounded p-5 text-center hover:border-gray-400">
                    <p class="font-semibold text-gray-900 text-sm">{{ $partenaire->nom }}</p>
                </a>
            @empty
                <p class="text-gray-500">Aucun partenaire référencé pour le moment.</p>
            @endforelse
        </div>
    </section>

@endsection