<x-layout title="Accueil">
    <section class="rounded-2xl bg-white px-6 py-12 text-center shadow-sm sm:px-12">
        <span class="inline-block rounded-full bg-indigo-100 px-4 py-2 text-sm font-medium text-indigo-700">
            Votre recherche d’alternance, organisée
        </span>

        <h1 class="mt-8 text-4xl font-bold tracking-tight sm:text-5xl">
            Bienvenue sur
            <span class="text-indigo-700">CandiTrack</span>
        </h1>

        <p class="mx-auto mt-5 max-w-xl text-lg text-gray-600">
            Retrouvez vos candidatures, suivez vos réponses et préparez
            vos prochaines étapes au même endroit.
        </p>

        <a href="{{ route(auth()->check() ? 'applications.index' : 'register') }}"
           class="mt-8 inline-block rounded-lg bg-indigo-700 px-6 py-3 font-semibold text-white transition hover:bg-indigo-800">
            @auth
                Voir mes candidatures →
            @else
                Créer un compte →
            @endauth
        </a>
    </section>

    <section class="mt-8 grid gap-6 sm:grid-cols-3">
        <article class="rounded-xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-indigo-700">
                Centralisez
            </h2>
            <p class="mt-2 text-gray-600">
                Retrouvez les entreprises et les postes auxquels vous postulez.
            </p>
        </article>

        <article class="rounded-xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-indigo-700">
                Suivez
            </h2>
            <p class="mt-2 text-gray-600">
                Consultez le statut de chaque candidature en un coup d’œil.
            </p>
        </article>

        <article class="rounded-xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-indigo-700">
                Avancez
            </h2>
            <p class="mt-2 text-gray-600">
                Gardez une vue claire sur vos démarches et vos prochaines étapes.
            </p>
        </article>
    </section>
</x-layout>
