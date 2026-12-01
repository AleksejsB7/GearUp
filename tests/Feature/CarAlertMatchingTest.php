<?php

use App\Models\CarAlert;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createCarAlertTestListing(User $user, array $attributes = []): Listing
{
    return $user->listings()->create(array_merge([
        'make' => 'Toyota',
        'model' => 'Corolla',
        'year' => 2020,
        'price' => 15000,
        'fuel_type' => 'benzīns',
        'mileage' => 100000,
    ], $attributes));
}

function createCarAlertForTest(User $user, array $attributes = []): CarAlert
{
    return $user->carAlerts()->create(array_merge([
        'make' => 'Toyota',
        'model' => 'Corolla',
        'year_from' => null,
        'year_to' => null,
        'price_from' => null,
        'price_to' => null,
    ], $attributes));
}

test('atbilst, ja marka un modelis sakrīt', function () {
    $user = User::factory()->create();
    $alert = createCarAlertForTest($user);
    $listing = createCarAlertTestListing($user);

    expect($alert->matches($listing))->toBeTrue();
});

test('neatbilst, ja marka vai modelis atšķiras', function () {
    $user = User::factory()->create();
    $alert = createCarAlertForTest($user);

    $otherMake = createCarAlertTestListing($user, ['make' => 'Honda']);
    $otherModel = createCarAlertTestListing($user, ['model' => 'Camry']);

    expect($alert->matches($otherMake))->toBeFalse();
    expect($alert->matches($otherModel))->toBeFalse();
});

test('gada un cenas robežas ir ieskaitot', function () {
    $user = User::factory()->create();
    $alert = createCarAlertForTest($user, [
        'year_from' => 2018,
        'year_to' => 2020,
        'price_from' => 10000,
        'price_to' => 15000,
    ]);

    $lower = createCarAlertTestListing($user, ['year' => 2018, 'price' => 10000]);
    $upper = createCarAlertTestListing($user, ['year' => 2020, 'price' => 15000]);
    $older = createCarAlertTestListing($user, ['year' => 2017, 'price' => 10000]);
    $expensive = createCarAlertTestListing($user, ['year' => 2020, 'price' => 15000.01]);

    expect($alert->matches($lower))->toBeTrue();
    expect($alert->matches($upper))->toBeTrue();
    expect($alert->matches($older))->toBeFalse();
    expect($alert->matches($expensive))->toBeFalse();
});

test('null diapazons nozīmē jebkurš', function () {
    $user = User::factory()->create();
    $alert = createCarAlertForTest($user);
    $listing = createCarAlertTestListing($user, ['year' => 1990, 'price' => 999999]);

    expect($alert->matches($listing))->toBeTrue();
});

test('reģistrs nav svarīgs', function () {
    $user = User::factory()->create();
    $alert = createCarAlertForTest($user, ['make' => 'toyota', 'model' => 'corolla']);
    $listing = createCarAlertTestListing($user, ['make' => 'Toyota', 'model' => 'Corolla']);

    expect($alert->matches($listing))->toBeTrue();
});
