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
            <a href="{{ route('accueil') }}" class="flex items-center gap-2">
                <img src="/logo-taaba-taaba.png" alt="Taaba Taaba" class="h-10 w-auto">
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm">
                <a href="{{ route('accueil') }}" class="hover:text-taaba-blue {{ request()->routeIs('accueil') ? 'text-taaba-navy font-semibold' : 'text-gray-600' }}">Accueil</a>
                <a href="{{ route('apropos') }}" class="hover:text-taaba-blue {{ request()->routeIs('apropos') ? 'text-taaba-navy font-semibold' : 'text-gray-600' }}">À propos</a>
                <a href="{{ route('programmes.index') }}" class="hover:text-taaba-blue {{ request()->routeIs('programmes.*') ? 'text-taaba-navy font-semibold' : 'text-gray-600' }}">Programmes</a>
                <a href="{{ route('appels.index') }}" class="hover:text-taaba-blue {{ request()->routeIs('appels.*') ? 'text-taaba-navy font-semibold' : 'text-gray-600' }}">Appels à projets</a>
                <a href="{{ route('projets.index') }}" class="hover:text-taaba-blue {{ request()->routeIs('projets.*') ? 'text-taaba-navy font-semibold' : 'text-gray-600' }}">Projets incubés</a>
                <a href="{{ route('actualites.index') }}" class="hover:text-taaba-blue {{ request()->routeIs('actualites.*') ? 'text-taaba-navy font-semibold' : 'text-gray-600' }}">Actualités</a>
                <a href="{{ route('contact.index') }}" class="hover:text-taaba-blue {{ request()->routeIs('contact.*') ? 'text-taaba-navy font-semibold' : 'text-gray-600' }}">Contact</a>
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

    <footer class="bg-taaba-navy text-white mt-16">
        <div class="max-w-6xl mx-auto px-4 py-10 text-sm">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <img src="/logo-taaba-taaba.png" alt="Taaba Taaba" class="h-8 w-auto mb-3 brightness-0 invert">
                    <p class="text-blue-100">Incubateur / Accélérateur dédié à la promotion de projets à fort impact social, environnemental et académique.</p>
                </div>
                <div>
                    <p class="font-semibold text-white mb-2">Contact</p>
                    <p class="text-blue-100">Tél. 77 633 77 73 - 77 390 88 05</p>
                    <p class="text-blue-100">BP: 22448 DKR PONTY</p>
                    <p class="text-blue-100">iconegroupe@gmail.com</p>
                </div>
                <div>
                    <p class="font-semibold text-white mb-2">Newsletter</p>
                    <form action="{{ route('newsletter.store') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="email" name="email" placeholder="Votre email" required
                               class="border border-white/30 bg-white/10 rounded px-3 py-2 text-sm w-full text-white placeholder-blue-200">
                        <button type="submit" class="bg-taaba-blue hover:bg-taaba-light text-white text-sm px-4 py-2 rounded whitespace-nowrap transition">S'inscrire</button>
                    </form>
                </div>
            </div>
            <p class="mt-8 text-xs text-blue-200">
                &copy; {{ date('Y') }} Taaba Taaba. Tous droits réservés.
                <a href="{{ route('login') }}" class="hover:text-white">· Espace admin</a>
            </p>
        </div>
    </footer>

</body>
</html>