@props(['title' => 'Suivi de candidature'])

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title }} — CandiTrack</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-900">
    <header class="bg-indigo-700 text-white">
        <nav class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-6 py-5">
            <span class="text-xl font-bold">CandiTrack</span>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                @if (request()->routeIs('application.*', 'applications.*', 'login', 'register'))
                    <a href="{{ route('home') }}" class="hover:underline">Accueil</a>
                @endif

                @auth
                    @if (request()->routeIs('home'))
                        <a href="{{ route('application.index') }}" class="hover:underline">Mes candidatures</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="cursor-pointer hover:underline">Se déconnecter</button>
                    </form>
                @else
                    @if (request()->routeIs('home'))
                        <a href="{{ route('login') }}" class="hover:underline">Se connecter</a>
                    @endif
                @endauth
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-5xl px-6 py-10">
        @if (session('success'))
            <p role="status" class="mb-6 rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</p>
        @endif

        {{ $slot }}
    </main>

    <footer class="px-6 py-6 text-center text-gray-600">
        CandiTrack — Suivi des candidatures à une alternance
    </footer>
</body>
</html>
