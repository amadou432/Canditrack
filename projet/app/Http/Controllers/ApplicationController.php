<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(): View
    {
        return view('application.index', [
            'applications' => Application::query()->latest('id')->get(),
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
        $application = Application::create($this->validateApplication($request));

        return redirect()->route('application.show', $application)
            ->with('success', 'Candidature ajoutée !');
    }

    public function show(Application $application): View
    {
        return view('application.show', [
            'candidature' => $application,
            'statuses' => Application::STATUSES,
        ]);
    }

    public function edit(Application $application): View
    {
        return view('applications.edit', [
            'application' => $application,
            'statuses' => Application::STATUSES,
        ]);
    }

    public function update(Request $request, Application $application): RedirectResponse
    {
        $application->update($this->validateApplication($request));

        return redirect()->route('application.show', $application)
            ->with('success', 'La candidature a bien été modifiée.');
    }

    public function destroy(Application $application): RedirectResponse
    {
        $application->delete();

        return redirect()->route('application.index')
            ->with('success', 'La candidature a bien été supprimée.');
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
