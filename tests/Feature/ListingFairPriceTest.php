<?php

use App\Models\Listing;

test('cena 8500 ir lēta', function () {
    $listing = Listing::factory()->create([
        'make' => 'BMW',
        'model' => '320',
        'year' => 2018,
        'price' => 8500,
    ]);

    Listing::factory()->count(3)->create([
        'make' => 'BMW',
        'model' => '320',
        'year' => 2018,
        'price' => 10000,
    ]);

    $result = $listing->fairPriceEvaluation();

    expect($result['status'])->toBe('lēta')
        ->and($result['diff_percent'])->toBe(-15);
});

test('cena 10200 ir taisnīga', function () {
    $listing = Listing::factory()->create([
        'make' => 'BMW',
        'model' => '320',
        'year' => 2018,
        'price' => 10200,
    ]);

    Listing::factory()->count(3)->create([
        'make' => 'BMW',
        'model' => '320',
        'year' => 2018,
        'price' => 10000,
    ]);

    $result = $listing->fairPriceEvaluation();

    expect($result['status'])->toBe('taisnīga');
});

test('cena 12000 ir dārga', function () {
    $listing = Listing::factory()->create([
        'make' => 'BMW',
        'model' => '320',
        'year' => 2018,
        'price' => 12000,
    ]);

    Listing::factory()->count(3)->create([
        'make' => 'BMW',
        'model' => '320',
        'year' => 2018,
        'price' => 10000,
    ]);

    $result = $listing->fairPriceEvaluation();

    expect($result['status'])->toBe('dārga')
        ->and($result['diff_percent'])->toBe(20);
});

test('ar 2 salīdzināmiem nav pietiekami datu', function () {
    $listing = Listing::factory()->create([
        'make' => 'BMW',
        'model' => '320',
        'year' => 2018,
        'price' => 8500,
    ]);

    Listing::factory()->count(2)->create([
        'make' => 'BMW',
        'model' => '320',
        'year' => 2018,
        'price' => 10000,
    ]);

    $result = $listing->fairPriceEvaluation();

    expect($result['status'])->toBe('nav_datu')
        ->and($result['count'])->toBe(2)
        ->and($result['average'])->toBeNull()
        ->and($result['diff_percent'])->toBeNull();
});

test('gads ārpus plus mīnus 2 netiek ieskaitīts', function () {
    $listing = Listing::factory()->create([
        'make' => 'BMW',
        'model' => '320',
        'year' => 2018,
        'price' => 8500,
    ]);

    Listing::factory()->count(3)->create([
        'make' => 'BMW',
        'model' => '320',
        'year' => 2018,
        'price' => 10000,
    ]);

    Listing::factory()->create([
        'make' => 'BMW',
        'model' => '320',
        'year' => 2021,
        'price' => 10000,
    ]);

    $result = $listing->fairPriceEvaluation();

    expect($result['count'])->toBe(3)
        ->and($result['status'])->toBe('lēta');
});
