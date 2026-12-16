<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCandidatureRequest;
use App\Models\Candidature;
use Illuminate\Http\RedirectResponse;

class CandidatureController extends Controller
{
    public function edit(Candidature $candidature)
    {
        return view('application.edit', [
            'candidature' => $candidature,
            'statuts' => Candidature::STATUTS,
        ]);
    }

    public function update(UpdateCandidatureRequest $request, Candidature $candidature): RedirectResponse
    {
        $candidature->update($request->validated());

        return redirect()
            ->route('application.show', $candidature)
            ->with('success', 'La candidature « '.$candidature->company.' » a bien été modifiée.');
    }

    public function destroy(Candidature $candidature): RedirectResponse
    {
        $company = $candidature->company;
        $candidature->delete();

        return redirect()
            ->route('application.index')
            ->with('success', 'La candidature « '.$company.' » a bien été supprimée.');
    }
}
