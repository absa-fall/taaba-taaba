@extends('layouts.public')

@section('title', 'Nos programmes - Taaba Taaba')

@section('content')

    <section class="max-w-6xl mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold text-taaba-navy mb-8">Nos programmes</h1>

        <div class="grid md:grid-cols-3 gap-6">
            @forelse ($programmes as $programme)
                <a href="{{ route('programmes.show', $programme->slug) }}" class="border border-gray-200 rounded p-5 hover:border-taaba-blue transition">
                    <p class="text-xs uppercase text-taaba-blue font-semibold mb-1">{{ $programme->type }}</p>
                    <p class="font-semibold text-taaba-navy">{{ $programme->titre }}</p>
                    <p class="text-sm text-gray-600 mt-2">{{ Str::limit($programme->description, 100) }}</p>
                </a>
            @empty
                <p class="text-gray-500">Aucun programme disponible pour le moment.</p>
            @endforelse
        </div>
    </section>

@endsection