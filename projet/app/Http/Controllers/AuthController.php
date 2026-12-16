<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Saisis ton adresse e-mail.',
            'email.email' => 'Saisis une adresse e-mail valide.',
            'password.required' => 'Saisis ton mot de passe.',
        ]);

        $credentials['email'] = mb_strtolower($credentials['email']);

        if (! $this->validPassword($credentials['password']) || ! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'L’adresse e-mail ou le mot de passe est incorrect.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->intended(route('applications.index'));
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Saisis ton nom.',
            'email.required' => 'Saisis ton adresse e-mail.',
            'email.email' => 'Saisis une adresse e-mail valide.',
            'password.required' => 'Saisis un mot de passe.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
        ]);

        if (! $this->validPassword($data['password'])) {
            return back()
                ->withErrors(['password' => 'Ce mot de passe n’a pas un format valide.'])
                ->withInput($request->only('name', 'email'));
        }

        $user = User::firstOrCreate(
            ['email' => mb_strtolower($data['email'])],
            ['name' => $data['name'], 'password' => Hash::make($data['password'])],
        );

        if (! $user->wasRecentlyCreated) {
            return back()
                ->withErrors(['email' => 'Cette adresse e-mail est déjà utilisée.'])
                ->withInput($request->only('name', 'email'));
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('applications.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function validPassword(string $password): bool
    {
        return strlen($password) <= 72 && ! str_contains($password, "\0");
    }
}
