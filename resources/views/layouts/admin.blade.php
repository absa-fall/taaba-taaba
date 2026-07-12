<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administration - Taaba Taaba')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-gray-900 text-white flex-shrink-0">
            <div class="p-5 border-b border-gray-800">
<img src="/logo-taaba-taaba.png" alt="Taaba Taaba" class="h-8 w-auto mb-1 bg-white rounded p-1">
                <p class="text-xs text-gray-400">Espace admin</p>
            </div>
            <nav class="p-4 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800' : '' }}">Tableau de bord</a>
                <a href="{{ route('admin.candidatures.index') }}" class="block px-3 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.candidatures.*') ? 'bg-gray-800' : '' }}">Candidatures</a>
                <a href="{{ route('admin.appels-a-projets.index') }}" class="block px-3 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.appels-a-projets.*') ? 'bg-gray-800' : '' }}">Appels à projets</a>
                <a href="{{ route('admin.programmes.index') }}" class="block px-3 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.programmes.*') ? 'bg-gray-800' : '' }}">Programmes</a>
                <a href="{{ route('admin.projets-incubes.index') }}" class="block px-3 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.projets-incubes.*') ? 'bg-gray-800' : '' }}">Projets incubés</a>
                <a href="{{ route('admin.actualites.index') }}" class="block px-3 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.actualites.*') ? 'bg-gray-800' : '' }}">Actualités</a>
                <a href="{{ route('admin.evenements.index') }}" class="block px-3 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.evenements.*') ? 'bg-gray-800' : '' }}">Événements</a>
                <a href="{{ route('admin.partenaires.index') }}" class="block px-3 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.partenaires.*') ? 'bg-gray-800' : '' }}">Partenaires</a>
                <a href="{{ route('admin.messages.index') }}" class="block px-3 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.messages.*') ? 'bg-gray-800' : '' }}">Messages contact</a>
                <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.users.*') ? 'bg-gray-800' : '' }}">Comptes admin</a>
            </nav>
            <div class="p-4 border-t border-gray-800 mt-4">
                <a href="{{ route('accueil') }}" class="block text-xs text-gray-400 hover:text-white mb-2">← Voir le site</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-gray-400 hover:text-white">Se déconnecter</button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-8">
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 text-sm px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3 rounded mb-6">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>