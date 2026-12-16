<?php

use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('a guest can register and log out', function () {
    $this->get(route('register'))->assertOk();
    $this->get(route('applications.index'))->assertRedirect(route('login'));

    $this->post(route('register.store'), [
        'name' => 'Camille',
        'email' => 'CAMILLE@example.test',
        'password' => 'mot-de-passe-de-test',
        'password_confirmation' => 'confirmation-incorrecte',
    ])->assertSessionHasErrors('password');
    $this->assertGuest();

    $this->post(route('register.store'), [
        'name' => 'Camille',
        'email' => 'CAMILLE@example.test',
        'password' => 'mot-de-passe-de-test',
        'password_confirmation' => 'mot-de-passe-de-test',
    ])->assertRedirect(route('applications.index'));

    $user = User::where('email', 'camille@example.test')->firstOrFail();
    expect(Hash::check('mot-de-passe-de-test', $user->password))->toBeTrue();
    $this->assertAuthenticatedAs($user);

    $this->post(route('logout'))->assertRedirect(route('home'));
    $this->assertGuest();
    $this->get(route('applications.index'))->assertRedirect(route('login'));

    $this->post(route('register.store'), [
        'name' => 'Autre nom',
        'email' => 'CAMILLE@example.test',
        'password' => 'autre-mot-de-passe',
        'password_confirmation' => 'autre-mot-de-passe',
    ])->assertSessionHasErrors('email');
    $this->assertGuest();
    $this->assertDatabaseCount('users', 1);
    expect(Hash::check('mot-de-passe-de-test', $user->refresh()->password))->toBeTrue();
});

test('login rejects an invalid password and accepts a valid one', function () {
    $user = User::factory()->create(['password' => 'mot-de-passe-de-test']);

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'incorrect'])
        ->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'mot-de-passe-de-test'])
        ->assertRedirect(route('applications.index'));
    $this->assertAuthenticatedAs($user);
});

test('an account can manage only its own applications', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $application = $owner->applications()->create([
        'company' => 'Entreprise privée',
        'position' => 'Technicien réseau',
        'status' => 'envoyee',
    ]);

    $this->actingAs($other)->get(route('applications.index'))->assertOk()->assertDontSee('Entreprise privée');
    $this->get(route('applications.show', $application))->assertNotFound();
    $this->get(route('applications.show', $application))->assertNotFound();
    $this->get(route('applications.edit', $application))->assertNotFound();
    $this->put(route('applications.update', $application))->assertNotFound();
    $this->delete(route('applications.destroy', $application))->assertNotFound();

    $this->actingAs($owner)->get(route('applications.show', $application))->assertOk()->assertSee('Entreprise privée');
    $this->post(route('applications.store'), [
        'company' => 'Nouvelle entreprise',
        'position' => 'Développeur',
        'status' => 'a_preparer',
        'user_id' => $other->id,
    ])->assertRedirect();

    $created = Application::where('company', 'Nouvelle entreprise')->firstOrFail();
    expect($created->user_id)->toBe($owner->id);

    $this->get(route('applications.edit', $created))->assertOk();
    $this->put(route('applications.update', $created), [
        'company' => $created->company,
        'position' => $created->position,
        'status' => 'entretien',
    ])->assertRedirect(route('applications.show', $created));
    expect($created->refresh()->status)->toBe('entretien');

    $this->delete(route('applications.destroy', $created))->assertRedirect(route('applications.index'));
    $this->get(route('applications.show', $created))->assertNotFound();
});
