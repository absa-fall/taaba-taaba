@extends('layouts.public')

@section('title', 'Contact - Taaba Taaba')

@section('content')

    <section class="max-w-3xl mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Contactez-nous</h1>

        <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                <input type="text" name="nom" value="{{ old('nom') }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sujet</label>
                <input type="text" name="sujet" value="{{ old('sujet') }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                <textarea name="message" rows="5" required
                          class="w-full border border-gray-300 rounded px-3 py-2 text-sm">{{ old('message') }}</textarea>
            </div>

            <button type="submit" class="bg-gray-900 text-white px-6 py-3 rounded text-sm">Envoyer</button>
        </form>

        <div class="mt-10 text-sm text-gray-600 space-y-1">
            <p><strong>Téléphone :</strong> 77 633 77 73 - 77 390 88 05</p>
            <p><strong>Adresse :</strong> BP: 22448 DKR PONTY</p>
            <p><strong>Email :</strong> iconegroupe@gmail.com</p>
        </div>
    </section>

@endsection