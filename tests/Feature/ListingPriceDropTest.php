<?php

use App\Models\Listing;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

test('cenas samazināšana saglabā old_price un aprēķina kritumu', function () {
    $user = User::factory()->create();
    $listing = Listing::factory()->for($user)->create([
        'price' => 10000,
        'old_price' => null,
    ]);

    $this->actingAs($user)
        ->put(route('listings.update', $listing), [
            'make' => $listing->make,
            'model' => $listing->model,
            'year' => $listing->year,
            'price' => 9000,
            'fuel_type' => $listing->fuel_type,
            'mileage' => $listing->mileage,
            'vehicle_type' => $listing->vehicle_type,
            'engine_volume' => $listing->engine_volume,
            'vin' => $listing->vin,
            'car_number' => $listing->car_number,
            'phone' => $listing->phone,
            'description' => $listing->description,
        ])
        ->assertRedirect(route('my-listings'));

    $listing->refresh();

    expect((float) $listing->old_price)->toBe(10000.0)
        ->and((float) $listing->price)->toBe(9000.0)
        ->and($listing->price_drop_percent)->toBe(10);
});

test('cenas palielināšana notīra old_price', function () {
    $user = User::factory()->create();
    $listing = Listing::factory()->for($user)->create([
        'price' => 10000,
        'old_price' => 9000,
    ]);

    $this->actingAs($user)
        ->put(route('listings.update', $listing), [
            'make' => $listing->make,
            'model' => $listing->model,
            'year' => $listing->year,
            'price' => 11000,
            'fuel_type' => $listing->fuel_type,
            'mileage' => $listing->mileage,
            'vehicle_type' => $listing->vehicle_type,
            'engine_volume' => $listing->engine_volume,
            'vin' => $listing->vin,
            'car_number' => $listing->car_number,
            'phone' => $listing->phone,
            'description' => $listing->description,
        ])
        ->assertRedirect(route('my-listings'));

    $listing->refresh();

    expect($listing->old_price)->toBeNull()
        ->and((float) $listing->price)->toBe(11000.0);
});

test('nemainot cenu esošais old_price paliek', function () {
    $user = User::factory()->create();
    $listing = Listing::factory()->for($user)->create([
        'price' => 10000,
        'old_price' => 12000,
    ]);

    $this->actingAs($user)
        ->put(route('listings.update', $listing), [
            'make' => $listing->make,
            'model' => $listing->model,
            'year' => $listing->year,
            'price' => 10000,
            'fuel_type' => $listing->fuel_type,
            'mileage' => $listing->mileage,
            'vehicle_type' => $listing->vehicle_type,
            'engine_volume' => $listing->engine_volume,
            'vin' => $listing->vin,
            'car_number' => $listing->car_number,
            'phone' => $listing->phone,
            'description' => $listing->description,
        ])
        ->assertRedirect(route('my-listings'));

    $listing->refresh();

    expect((float) $listing->old_price)->toBe(12000.0)
        ->and((float) $listing->price)->toBe(10000.0);
});
