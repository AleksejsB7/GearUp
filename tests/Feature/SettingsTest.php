<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('lietotājs var nomainīt vārdu un e-pastu', function () {
    $user = User::factory()->create([
        'name' => 'Vecais Vārds',
        'email' => 'vecais@example.com',
    ]);

    $this->actingAs($user)
        ->patch(route('settings.update'), [
            'name' => 'Jaunais Vārds',
            'email' => 'jaunais@example.com',
        ])
        ->assertRedirect(route('settings.edit'));

    $user->refresh();

    expect($user->name)->toBe('Jaunais Vārds')
        ->and($user->email)->toBe('jaunais@example.com');
});

test('e-pastu nevar nomainīt uz aizņemtu', function () {
    $otherUser = User::factory()->create([
        'email' => 'aiznemts@example.com',
    ]);

    $user = User::factory()->create([
        'email' => 'mans@example.com',
    ]);

    $this->actingAs($user)
        ->patch(route('settings.update'), [
            'name' => $user->name,
            'email' => $otherUser->email,
        ])
        ->assertSessionHasErrors('email');

    $user->refresh();

    expect($user->email)->toBe('mans@example.com');
});

test('lietotājs var nomainīt paroli', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('password.update'), [
            'current_password' => 'password',
            'password' => 'jauna-parole123',
            'password_confirmation' => 'jauna-parole123',
        ])
        ->assertSessionHasNoErrors();

    $user->refresh();

    expect(Hash::check('jauna-parole123', $user->password))->toBeTrue();

    $this->actingAs($user)
        ->put(route('password.update'), [
            'current_password' => 'nepareiza',
            'password' => 'otra-parole123',
            'password_confirmation' => 'otra-parole123',
        ])
        ->assertSessionHasErrorsIn('updatePassword', 'current_password');
});
