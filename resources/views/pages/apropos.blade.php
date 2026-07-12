@extends('layouts.public')

@section('title', 'À propos - Taaba Taaba')

@section('content')

    <section class="max-w-4xl mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold text-taaba-navy mb-6">À propos de Taaba Taaba</h1>

        <p class="text-gray-700 leading-relaxed mb-4">
            L'incubateur Taaba Taaba est une structure d'accompagnement dédiée à la promotion de projets à fort impact social, environnemental ou académique. Il s'adresse principalement à des jeunes entrepreneurs, des chercheurs, des étudiants et des porteurs de projets engagés dans le développement durable et l'innovation sociale.
        </p>

        <h2 class="text-xl font-semibold text-taaba-navy mt-8 mb-3">Nos missions</h2>
        <ul class="space-y-2">
            <li class="flex items-start gap-3">
                <div class="bg-blue-50 text-taaba-blue rounded-full p-1.5 flex-shrink-0 mt-0.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
                <span class="text-gray-700">Accompagner les porteurs de projets à impact social</span>
            </li>
            <li class="flex items-start gap-3">
                <div class="bg-blue-50 text-taaba-blue rounded-full p-1.5 flex-shrink-0 mt-0.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
                <span class="text-gray-700">Donner de la visibilité aux initiatives innovantes</span>
            </li>
            <li class="flex items-start gap-3">
                <div class="bg-blue-50 text-taaba-blue rounded-full p-1.5 flex-shrink-0 mt-0.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
                <span class="text-gray-700">Créer des ponts entre le monde académique et l'entrepreneuriat</span>
            </li>
        </ul>
    </section>

@endsection