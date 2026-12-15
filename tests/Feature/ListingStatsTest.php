<?php

use App\Models\Listing;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

test('cits lietotājs atver sludinājumu un views_count palielinās', function () {
    $owner = User::factory()->create();
    $viewer = User::factory()->create();
    $listing = Listing::factory()->for($owner)->create();

    $this->actingAs($viewer)->get(route('listings.show', $listing))->assertOk();

    $listing->refresh();

    expect($listing->views_count)->toBe(1);
});

test('īpašnieks atver savu sludinājumu un views_count nemainās', function () {
    $owner = User::factory()->create();
    $listing = Listing::factory()->for($owner)->create();

    $this->actingAs($owner)->get(route('listings.show', $listing))->assertOk();

    $listing->refresh();

    expect($listing->views_count)->toBe(0);
});

test('savesCount atgriež saglabājušo lietotāju skaitu', function () {
    $owner = User::factory()->create();
    $userOne = User::factory()->create();
    $userTwo = User::factory()->create();
    $listing = Listing::factory()->for($owner)->create();

    $listing->savedByUsers()->attach($userOne->id);
    $listing->savedByUsers()->attach($userTwo->id);

    expect($listing->savesCount())->toBe(2);
});
