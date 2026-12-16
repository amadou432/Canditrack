<x-layout :title="$candidature->company">
    <a href="{{ route('applications.index') }}" class="text-indigo-700 hover:underline">
        ← Retour aux candidatures
    </a>

    <article class="mt-6 rounded-xl bg-white p-6 shadow-sm">
        <h1 class="wrap-anywhere text-3xl font-bold">{{ $candidature->company }}</h1>
        <p class="mt-4 wrap-anywhere text-lg">{{ $candidature->position }}</p>
        <p class="mt-4 font-medium text-indigo-700">
            Statut : {{ $statuses[$candidature->status] ?? $candidature->status }}
        </p>

        @if ($candidature->applied_at || $candidature->offer_url || $candidature->notes)
            <dl class="mt-6 space-y-4">
                @if ($candidature->applied_at)
                    <div>
                        <dt class="font-medium">Date de candidature</dt>
                        <dd>{{ $candidature->applied_at->format('d/m/Y') }}</dd>
                    </div>
                @endif
                @if ($candidature->offer_url)
                    <div>
                        <dt class="font-medium">Lien de l’offre</dt>
                        <dd class="wrap-anywhere">{{ $candidature->offer_url }}</dd>
                    </div>
                @endif
                @if ($candidature->notes)
                    <div>
                        <dt class="font-medium">Notes</dt>
                        <dd class="whitespace-pre-wrap wrap-anywhere">{{ $candidature->notes }}</dd>
                    </div>
                @endif
            </dl>
        @endif

        <div class="mt-6 flex flex-wrap items-start gap-4 border-t border-gray-200 pt-4">
            <a href="{{ route('applications.edit', $candidature) }}" class="font-medium text-indigo-700 hover:underline">
                Modifier
            </a>

            <details>
                <summary class="cursor-pointer font-medium text-red-700">Supprimer</summary>
                <form method="POST" action="{{ route('applications.destroy', $candidature) }}" class="mt-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded bg-red-700 px-4 py-2 font-semibold text-white hover:bg-red-800">
                        Confirmer la suppression
                    </button>
                </form>
            </details>
        </div>
    </article>
</x-layout>
