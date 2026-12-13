<x-layout :title="$candidature['company']">
    <a href="{{ route('application.index') }}"
       class="text-indigo-700 hover:underline">
        ← Retour aux candidatures
    </a>

    <article class="mt-6 rounded-xl bg-white p-6 shadow-sm">
        <h1 class="text-3xl font-bold">
            {{ $candidature['company'] }}
        </h1>

        <p class="mt-4 text-lg">
            {{ $candidature['position'] }}
        </p>

        <p class="mt-4 font-medium text-indigo-700">
            Statut : {{ $candidature['status'] }}
        </p>
    </article>
</x-layout>