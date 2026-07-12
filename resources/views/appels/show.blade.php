@extends('layouts.public')

@section('title', $appel->titre . ' - Taaba Taaba')

@section('content')

    <section class="max-w-3xl mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold text-taaba-navy mb-2">{{ $appel->titre }}</h1>
        <p class="text-sm text-gray-400 mb-6">
            Ouvert du {{ \Carbon\Carbon::parse($appel->date_debut)->format('d/m/Y') }}
            au {{ \Carbon\Carbon::parse($appel->date_limite)->format('d/m/Y') }}
        </p>

        <div class="text-gray-700 leading-relaxed whitespace-pre-line mb-12">{{ $appel->description }}</div>

        <div class="border-t border-gray-200 pt-10">
            <h2 class="text-2xl font-bold text-taaba-navy mb-6">Déposer ma candidature</h2>

            <form action="{{ route('candidatures.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="appel_a_projet_id" value="{{ $appel->id }}">

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                        <input type="text" name="nom" value="{{ old('nom') }}" required
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-taaba-blue focus:border-taaba-blue">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                        <input type="text" name="prenom" value="{{ old('prenom') }}" required
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-taaba-blue focus:border-taaba-blue">
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-taaba-blue focus:border-taaba-blue">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                        <input type="text" name="telephone" value="{{ old('telephone') }}" required
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-taaba-blue focus:border-taaba-blue">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom du projet</label>
                    <input type="text" name="nom_projet" value="{{ old('nom_projet') }}" required
                           class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-taaba-blue focus:border-taaba-blue">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description du projet</label>
                    <textarea name="description_projet" rows="5" required
                              class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-taaba-blue focus:border-taaba-blue">{{ old('description_projet') }}</textarea>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dossier projet (PDF/Word)</label>
                        <input type="file" name="dossier_projet" accept=".pdf,.doc,.docx"
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">CV (PDF/Word)</label>
                        <input type="file" name="cv" accept=".pdf,.doc,.docx"
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>
                </div>

                <button type="submit" class="bg-taaba-blue hover:bg-taaba-light text-white px-6 py-3 rounded text-sm transition">Envoyer ma candidature</button>
            </form>
        </div>
    </section>

@endsection