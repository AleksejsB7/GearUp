<?php

use App\Models\CarAlert;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('viesis tiek pārsūtīts uz login', function () {
    $this->post(route('alerts.store'))->assertRedirect(route('login'));
});

test('var izveidot paziņojumu', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('alerts.store'), [
        'make' => 'Toyota',
        'model' => 'Corolla',
        'year_from' => 2015,
        'year_to' => 2020,
        'price_from' => 5000,
        'price_to' => 8000,
    ])->assertRedirect()
        ->assertSessionHas('alert_status');

    expect($user->carAlerts()->count())->toBe(1);
    expect($user->carAlerts()->first()->make)->toBe('Toyota');
});

test('bez markas vai modeļa dod kļūdu', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('alerts.store'), [
        'make' => '',
        'model' => '',
    ])->assertSessionHasErrors(['make', 'model']);
});

test('year_to < year_from un price_to < price_from dod kļūdu', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('alerts.store'), [
        'make' => 'Toyota',
        'model' => 'Corolla',
        'year_from' => 2020,
        'year_to' => 2018,
        'price_from' => 9000,
        'price_to' => 5000,
    ])->assertSessionHasErrors(['year_to', 'price_to']);
});

test('var dzēst savu, svešu nevar', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $alert = $user->carAlerts()->create([
        'make' => 'Toyota',
        'model' => 'Corolla',
    ]);

    $this->actingAs($other)->delete(route('alerts.destroy', $alert))->assertForbidden();
    expect(CarAlert::count())->toBe(1);

    $this->actingAs($user)->delete(route('alerts.destroy', $alert))->assertRedirect();
    expect(CarAlert::count())->toBe(0);
});

test('navigācijā autentificēts lietotājs redz Paziņojumi, viesis neredz', function () {
    $user = User::factory()->create();

    $this->get(route('listings.index'))->assertDontSee('Paziņojumi');
    $this->actingAs($user)->get(route('listings.index'))->assertSee('Paziņojumi');
});
