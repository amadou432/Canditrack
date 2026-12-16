<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        return view('applications.index', [
            'applications' => $request->user()->applications()->latest('id')->get(),
            'statuses' => Application::STATUSES,
        ]);
    }

    public function create(): View
    {
        return view('applications.create', [
            'application' => new Application,
            'statuses' => Application::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $application = $request->user()->applications()->create($this->validateApplication($request));

        return redirect()->route('applications.show', $application)
            ->with('success', 'Candidature ajoutée !');
    }

    public function show(Request $request, string $application): View
    {
        return view('applications.show', [
            'candidature' => $this->findApplication($request, $application),
            'statuses' => Application::STATUSES,
        ]);
    }

    public function edit(Request $request, string $application): View
    {
        return view('applications.edit', [
            'application' => $this->findApplication($request, $application),
            'statuses' => Application::STATUSES,
        ]);
    }

    public function update(Request $request, string $application): RedirectResponse
    {
        $candidature = $this->findApplication($request, $application);
        $candidature->update($this->validateApplication($request));

        return redirect()->route('applications.show', $candidature)
            ->with('success', 'La candidature a bien été modifiée.');
    }

    public function destroy(Request $request, string $application): RedirectResponse
    {
        $this->findApplication($request, $application)->delete();

        return redirect()->route('applications.index')
            ->with('success', 'La candidature a bien été supprimée.');
    }

    private function findApplication(Request $request, string $id): Application
    {
        return $request->user()->applications()->findOrFail($id);
    }

    private function validateApplication(Request $request): array
    {
        return $request->validate([
            'company' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(Application::STATUSES))],
            'applied_at' => ['nullable', 'date'],
            'offer_url' => ['nullable', 'url', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
