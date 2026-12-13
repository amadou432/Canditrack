<x-layout title="Nouvelle candidature">
    <h1 class="text-3xl font-bold">Nouvelle candidature</h1>
    @if (session('success'))
     <p class="mt-4 rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</p>
    @endif


    <form method="POST" action="{{ route('applications.store') }}" class="mt-6 rounded-xl bg-white p-6 shadow-sm">
        @csrf

        <div>
            <label for="company" class="block font-medium">Entreprise</label>
            <input value="{{ old('company') }}" type="text" id="company" name="company" class="mt-1 w-full rounded border p-2">
            @error('company')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-4">
            <label for="position" class="block font-medium">Poste</label>
            <input value="{{ old('position') }}" type="text" id="position" name="position" class="mt-1 w-full rounded border p-2">
            @error('position')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

         
        <div class="mt-4">
            <label for="status" class="block font-medium">Statut :</label>
            <select id="status" name="status" class="mt-1 w-full rounded border p-2">
                @foreach ($statuses as $value => $label)
                    <option @selected(old('status', 'a_preparer') == $value) value="{{$value}}">{{$label}}</option>
                @endforeach
            </select>
            @error('status')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-4">
            <label for="applied_at" class="block font-medium">Date de candidature</label>
            <input value="{{ old('applied_at') }}" type="date" id="applied_at" name="applied_at" class="mt-1 w-full rounded border p-2">
            @error('applied_at')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-4">
            <label for="offer_url" class="block font-medium">Lien de l'offre</label>
            <input value="{{ old('offer_url') }}" type="url" id="offer_url" name="offer_url" class="mt-1 w-full rounded border p-2">
            @error('offer_url')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-4">
            <label for="notes" class="block font-medium">Notes : </label>
            <textarea id="notes" name="notes" class="mt-1 w-full rounded border p-2">{{old('notes')}}</textarea>
            @error('notes')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

       

        

        <button type="submit" class="mt-6 rounded bg-indigo-700 px-4 py-2 text-white">
            Enregistrer
        </button>
    </form>
</x-layout>    