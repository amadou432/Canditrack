<x-layout>    
    <h1 class="text-3xl font-bold">Mes candidatures</h1>

    <p class="mt-2 text-gray-600">
        Retrouvez les entreprises contactées et vos prochaines étapes.
    </p>

    @forelse ($application as $candidature)
        <article class="mt-6 rounded-xl bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold">
                {{ $candidature['company'] }}
            </h2>

            <p class="mt-2">
                {{ $candidature['position'] }}
            </p>

            <p class="mt-4 font-medium text-indigo-700">
                Statut : {{ $candidature['status'] }}
            </p>

            <a href="{{ route('application.show', ['id' => $candidature['id']]) }}"
               class="mt-4 inline-block text-indigo-700 hover:underline">
                Voir le détail
            </a>
        </article>
        @empty
            <p class="mt-6 text-gray-600">
                Vous n’avez pas encore de candidature.
            </p>
    @endforelse
</x-layout>
