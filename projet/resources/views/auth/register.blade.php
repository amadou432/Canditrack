<x-layout title="Créer un compte">
    <section class="mx-auto max-w-md rounded-xl bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-3xl font-bold">Créer un compte</h1>

        <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block font-medium">Nom</label>
                <input id="name" name="name" type="text" autocomplete="name" required maxlength="255"
                       value="{{ old('name') }}" class="mt-1 w-full rounded border p-2">
                @error('name')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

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
                <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8"
                       aria-describedby="password-help" class="mt-1 w-full rounded border p-2">
                <p id="password-help" class="mt-1 text-sm text-gray-600">Au moins 8 caractères.</p>
                @error('password')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block font-medium">Confirmer le mot de passe</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                       autocomplete="new-password" required class="mt-1 w-full rounded border p-2">
            </div>

            <button type="submit" class="w-full rounded-lg bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-800">
                Créer mon compte
            </button>
        </form>

        <p class="mt-6 text-sm text-gray-600">
            Déjà un compte ?
            <a href="{{ route('login') }}" class="font-medium text-indigo-700 underline">Se connecter</a>
        </p>
    </section>
</x-layout>
