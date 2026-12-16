<x-layout title="Mes candidatures">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Mes candidatures</h1>
            <p class="mt-2 text-gray-600">
                Retrouvez les entreprises contactées et vos prochaines étapes.
            </p>
        </div>

        <a href="{{ route('applications.create') }}"
           class="rounded-lg bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800">
            Ajouter une candidature
        </a>
    </div>

    @forelse ($applications as $candidature)
        <article class="mt-6 rounded-xl bg-white p-6 shadow-sm">
            <h2 class="wrap-anywhere text-xl font-semibold">{{ $candidature->company }}</h2>

            <p class="mt-2 wrap-anywhere">{{ $candidature->position }}</p>

            <p class="mt-4 font-medium text-indigo-700">
                Statut : {{ $statuses[$candidature->status] ?? $candidature->status }}
            </p>

            <a href="{{ route('applications.show', $candidature) }}"
               class="mt-4 inline-block text-indigo-700 hover:underline">
                Voir le détail
            </a>
        </article>
    @empty
        <p class="mt-6 text-gray-600">Vous n’avez pas encore de candidature.</p>
    @endforelse
</x-layout>
