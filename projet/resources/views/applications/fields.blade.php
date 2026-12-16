<div>
    <label for="company" class="block font-medium">Entreprise</label>
    <input id="company" name="company" type="text" required maxlength="255"
           value="{{ old('company', $application->company) }}" class="mt-1 w-full rounded border p-2">
    @error('company')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="position" class="block font-medium">Poste</label>
    <input id="position" name="position" type="text" required maxlength="255"
           value="{{ old('position', $application->position) }}" class="mt-1 w-full rounded border p-2">
    @error('position')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="status" class="block font-medium">Statut</label>
    <select id="status" name="status" class="mt-1 w-full rounded border p-2">
        @foreach ($statuses as $value => $label)
            <option value="{{ $value }}" @selected(old('status', $application->status ?? 'a_preparer') === $value)>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('status')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="applied_at" class="block font-medium">Date de candidature</label>
    <input id="applied_at" name="applied_at" type="date"
           value="{{ old('applied_at', $application->applied_at?->format('Y-m-d')) }}" class="mt-1 w-full rounded border p-2">
    @error('applied_at')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="offer_url" class="block font-medium">Lien de l’offre</label>
    <input id="offer_url" name="offer_url" type="url" maxlength="2048"
           value="{{ old('offer_url', $application->offer_url) }}" class="mt-1 w-full rounded border p-2">
    @error('offer_url')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="notes" class="block font-medium">Notes</label>
    <textarea id="notes" name="notes" rows="4" maxlength="5000"
              class="mt-1 w-full rounded border p-2">{{ old('notes', $application->notes) }}</textarea>
    @error('notes')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
