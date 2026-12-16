<x-layout title="Modifier la candidature">
    <a href="{{ route('applications.show', $application) }}" class="text-indigo-700 hover:underline">
        ← Retour à la fiche
    </a>
    <h1 class="mt-4 text-3xl font-bold">Modifier la candidature</h1>

    <form method="POST" action="{{ route('applications.update', $application) }}" class="mt-6 rounded-xl bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('applications.fields')

        <button type="submit" class="mt-6 rounded bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800">
            Enregistrer les modifications
        </button>
    </form>
</x-layout>
