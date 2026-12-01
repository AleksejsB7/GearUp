<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('lietotājs var nomainīt vārdu un e-pastu', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patch('/settings', [
        'name' => 'Jānis Bērziņš',
        'email' => 'janis@example.com',
    ])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', 'settings-updated')
        ->assertRedirect(route('settings.edit'));

    expect($user->fresh()->name)->toBe('Jānis Bērziņš');
    expect($user->fresh()->email)->toBe('janis@example.com');
});

test('e-pastu nevar nomainīt uz cita lietotāja e-pastu, bet savu var paturēt', function () {
    User::factory()->create(['email' => 'cits@example.com']);
    $user = User::factory()->create(['email' => 'mans@example.com']);

    $this->actingAs($user)->patch('/settings', [
        'name' => 'Jauns Vārds',
        'email' => 'cits@example.com',
    ])->assertSessionHasErrors('email');

    expect($user->fresh()->email)->toBe('mans@example.com');

    $this->actingAs($user)->patch('/settings', [
        'name' => 'Jauns Vārds',
        'email' => 'mans@example.com',
    ])->assertSessionHasNoErrors();

    expect($user->fresh()->name)->toBe('Jauns Vārds');
});

test('paroli var nomainīt tikai ar pareizu esošo paroli', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->put('/password', [
        'current_password' => 'nepareiza',
        'password' => 'jaunaparole123',
        'password_confirmation' => 'jaunaparole123',
    ])->assertSessionHasErrorsIn('updatePassword', 'current_password');

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();

    $this->actingAs($user)->put('/password', [
        'current_password' => 'password',
        'password' => 'jaunaparole123',
        'password_confirmation' => 'jaunaparole123',
    ])->assertSessionHasNoErrors();

    expect(Hash::check('jaunaparole123', $user->fresh()->password))->toBeTrue();
});
