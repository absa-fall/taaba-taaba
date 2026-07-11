<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Taaba Taaba - Incubateur / Accélérateur')</title>
    <meta name="description" content="Taaba Taaba, incubateur dédié à la promotion de projets à fort impact social, environnemental et académique.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-800">

    <header class="border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('accueil') }}" class="text-xl font-bold text-gray-900">Taaba Taaba</a>

            <nav class="hidden md:flex items-center gap-6 text-sm">
                <a href="{{ route('accueil') }}" class="hover:text-gray-900 {{ request()->routeIs('accueil') ? 'text-gray-900 font-semibold' : 'text-gray-600' }}">Accueil</a>
                <a href="{{ route('apropos') }}" class="hover:text-gray-900 {{ request()->routeIs('apropos') ? 'text-gray-900 font-semibold' : 'text-gray-600' }}">À propos</a>
                <a href="{{ route('programmes.index') }}" class="hover:text-gray-900 {{ request()->routeIs('programmes.*') ? 'text-gray-900 font-semibold' : 'text-gray-600' }}">Programmes</a>
                <a href="{{ route('appels.index') }}" class="hover:text-gray-900 {{ request()->routeIs('appels.*') ? 'text-gray-900 font-semibold' : 'text-gray-600' }}">Appels à projets</a>
                <a href="{{ route('projets.index') }}" class="hover:text-gray-900 {{ request()->routeIs('projets.*') ? 'text-gray-900 font-semibold' : 'text-gray-600' }}">Projets incubés</a>
                <a href="{{ route('actualites.index') }}" class="hover:text-gray-900 {{ request()->routeIs('actualites.*') ? 'text-gray-900 font-semibold' : 'text-gray-600' }}">Actualités</a>
                <a href="{{ route('contact.index') }}" class="hover:text-gray-900 {{ request()->routeIs('contact.*') ? 'text-gray-900 font-semibold' : 'text-gray-600' }}">Contact</a>
            </nav>
        </div>
    </header>

    <main>
        @if (session('success'))
            <div class="max-w-6xl mx-auto px-4 mt-4">
                <div class="bg-green-50 border border-green-200 text-green-800 text-sm px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="max-w-6xl mx-auto px-4 mt-4">
                <div class="bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-gray-200 mt-16">
        <div class="max-w-6xl mx-auto px-4 py-10 text-sm text-gray-600">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <p class="font-semibold text-gray-900 mb-2">Taaba Taaba</p>
                    <p>Incubateur / Accélérateur dédié à la promotion de projets à fort impact social, environnemental et académique.</p>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 mb-2">Contact</p>
                    <p>Tél. 77 633 77 73 - 77 390 88 05</p>
                    <p>BP: 22448 DKR PONTY</p>
                    <p>iconegroupe@gmail.com</p>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 mb-2">Newsletter</p>
                    <form action="{{ route('newsletter.store') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="email" name="email" placeholder="Votre email" required
                               class="border border-gray-300 rounded px-3 py-2 text-sm w-full">
                        <button type="submit" class="bg-gray-900 text-white text-sm px-4 py-2 rounded whitespace-nowrap">S'inscrire</button>
                    </form>
                </div>
            </div>
           <p class="mt-8 text-xs text-gray-400">
    &copy; {{ date('Y') }} Taaba Taaba. Tous droits réservés.
    <a href="{{ route('login') }}" class="hover:text-gray-600">· Espace admin</a>
</p>
        </div>
    </footer>

</body>
</html>