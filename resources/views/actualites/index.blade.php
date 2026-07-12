@extends('layouts.public')

@section('title', 'Actualités - Taaba Taaba')

@section('content')

    <section class="max-w-6xl mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold text-taaba-navy mb-8">Actualités</h1>

        <div class="grid md:grid-cols-3 gap-6">
            @forelse ($actualites as $actualite)
                <a href="{{ route('actualites.show', $actualite->slug) }}" class="border border-gray-200 rounded p-5 hover:border-taaba-blue transition">
                    <p class="text-xs text-gray-400 mb-1">{{ $actualite->publie_le?->format('d/m/Y') }}</p>
                    <p class="font-semibold text-taaba-navy">{{ $actualite->titre }}</p>
                    <p class="text-sm text-gray-600 mt-2">{{ Str::limit(strip_tags($actualite->contenu), 100) }}</p>
                </a>
            @empty
                <p class="text-gray-500">Aucune actualité pour le moment.</p>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $actualites->links() }}
        </div>
    </section>

@endsection