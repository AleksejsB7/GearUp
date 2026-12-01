<?php

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

function createListingForSimilarTest(User $user, string $make, string $model, int $year): Listing
{
    return $user->listings()->create([
        'make' => $make,
        'model' => $model,
        'year' => $year,
        'price' => 10000,
        'fuel_type' => 'benzīns',
        'mileage' => 100000,
    ]);
}

test('similarListings atgriež tikai tos pašus marku un modeli ar gadu diapazonu +-2 un bez paša sludinājuma', function () {
    $user = User::factory()->create();
    $listing = createListingForSimilarTest($user, 'Toyota', 'Corolla', 2020);
    $nearOld = createListingForSimilarTest($user, 'Toyota', 'Corolla', 2018);
    $nearNew = createListingForSimilarTest($user, 'Toyota', 'Corolla', 2022);
    createListingForSimilarTest($user, 'Toyota', 'Corolla', 2017);
    createListingForSimilarTest($user, 'Toyota', 'Corolla', 2023);
    createListingForSimilarTest($user, 'Toyota', 'Camry', 2020);
    createListingForSimilarTest($user, 'Honda', 'Corolla', 2020);

    $ids = $listing->similarListings()->pluck('id')->sort()->values()->all();

    expect($ids)->toBe([$nearOld->id, $nearNew->id]);
});

test('sludinājuma lapā ir poga, ja ir līdzīgi sludinājumi', function () {
    $user = User::factory()->create();
    $listing = createListingForSimilarTest($user, 'Toyota', 'Corolla', 2020);
    createListingForSimilarTest($user, 'Toyota', 'Corolla', 2019);

    $this->get(route('listings.show', $listing))
        ->assertOk()
        ->assertSee(route('listings.similar', $listing), false)
        ->assertSee('Skatīt līdzīgus sludinājumus');
});

test('sludinājuma lapā nav pogas, ja nav līdzīgu sludinājumu', function () {
    $user = User::factory()->create();
    $listing = createListingForSimilarTest($user, 'Toyota', 'Corolla', 2020);

    $this->get(route('listings.show', $listing))
        ->assertOk()
        ->assertDontSee('Skatīt līdzīgus sludinājumus');
});

test('līdzīgo sludinājumu lapa rāda tikai atbilstošos sludinājumus', function () {
    $user = User::factory()->create();
    $listing = createListingForSimilarTest($user, 'Honda', 'Civic', 2020);
    createListingForSimilarTest($user, 'Honda', 'Civic', 2019);
    createListingForSimilarTest($user, 'Honda', 'Civic', 2017);
    createListingForSimilarTest($user, 'Honda', 'Accord', 2020);

    $this->get(route('listings.similar', $listing))
        ->assertOk()
        ->assertSee('Gads: 2019')
        ->assertDontSee('Gads: 2017')
        ->assertDontSee('Accord');
});
