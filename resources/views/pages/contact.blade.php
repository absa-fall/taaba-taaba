@extends('layouts.public')

@section('title', 'Contact - Taaba Taaba')

@section('content')

    <section class="max-w-3xl mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold text-taaba-navy mb-6">Contactez-nous</h1>

        <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                <input type="text" name="nom" value="{{ old('nom') }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-taaba-blue focus:border-taaba-blue">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-taaba-blue focus:border-taaba-blue">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sujet</label>
                <input type="text" name="sujet" value="{{ old('sujet') }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-taaba-blue focus:border-taaba-blue">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                <textarea name="message" rows="5" required
                          class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-taaba-blue focus:border-taaba-blue">{{ old('message') }}</textarea>
            </div>

            <button type="submit" class="bg-taaba-blue hover:bg-taaba-light text-white px-6 py-3 rounded text-sm transition">Envoyer</button>
        </form>

        <div class="mt-12 border-t border-gray-100 pt-10 grid sm:grid-cols-3 gap-6">
            <div class="flex items-start gap-3">
                <div class="bg-blue-50 text-taaba-blue rounded-full p-2.5 flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-taaba-navy">Téléphone</p>
                    <p class="text-sm text-gray-600 mt-0.5">77 633 77 73</p>
                    <p class="text-sm text-gray-600">77 390 88 05</p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="bg-blue-50 text-taaba-blue rounded-full p-2.5 flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <path d="m22 6-10 7L2 6"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-taaba-navy">Email</p>
                    <p class="text-sm text-gray-600 mt-0.5">iconegroupe@gmail.com</p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="bg-blue-50 text-taaba-blue rounded-full p-2.5 flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-taaba-navy">Adresse</p>
                    <p class="text-sm text-gray-600 mt-0.5">BP: 22448 DKR PONTY</p>
                </div>
            </div>
        </div>
    </section>

@endsection