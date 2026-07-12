@extends('layouts.public')

@section('title', 'Appels à projets - Taaba Taaba')

@section('content')

    <section class="max-w-6xl mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold text-taaba-navy mb-8">Appels à projets</h1>

        <div class="grid md:grid-cols-2 gap-6">
            @forelse ($appels as $appel)
                <a href="{{ route('appels.show', $appel->slug) }}" class="border border-gray-200 rounded p-5 hover:border-taaba-blue transition">
                    <p class="font-semibold text-taaba-navy">{{ $appel->titre }}</p>
                    <p class="text-sm text-gray-600 mt-2">{{ Str::limit($appel->description, 120) }}</p>
                    <p class="text-xs text-gray-400 mt-3">Date limite : {{ \Carbon\Carbon::parse($appel->date_limite)->format('d/m/Y') }}</p>
                </a>
            @empty
                <p class="text-gray-500">Aucun appel à projets actif pour le moment.</p>
            @endforelse
        </div>
    </section>

@endsection