<x-layout title="Connexion">
    <section class="mx-auto max-w-md rounded-xl bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-3xl font-bold">Connexion</h1>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block font-medium">Adresse e-mail</label>
                <input id="email" name="email" type="email" autocomplete="username" required maxlength="255"
                       value="{{ old('email') }}" class="mt-1 w-full rounded border p-2">
                @error('email')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block font-medium">Mot de passe</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                       class="mt-1 w-full rounded border p-2">
                @error('password')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full rounded-lg bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800">
                Se connecter
            </button>
        </form>

        <p class="mt-6 text-sm text-gray-600">
            <a href="{{ route('register') }}" class="font-medium text-indigo-700 underline">Créer un compte</a>
        </p>
    </section>
</x-layout>
