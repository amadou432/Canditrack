<x-layout title="Nouvelle candidature">
    <a href="{{ route('applications.index') }}" class="text-indigo-700 hover:underline">
        ← Retour aux candidatures
    </a>
    <h1 class="mt-4 text-3xl font-bold">Nouvelle candidature</h1>

    <form method="POST" action="{{ route('applications.store') }}" class="mt-6 rounded-xl bg-white p-6 shadow-sm">
        @csrf
        @include('applications.fields')

        <button type="submit" class="mt-6 rounded bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800">
            Enregistrer
        </button>
    </form>
</x-layout>
