<?php

use App\Models\CarAlert;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createInboxListing(User $user, array $attributes = []): Listing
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

function createInboxAlert(User $user, array $attributes = []): CarAlert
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

test('atbilstošs sludinājums izveido paziņojumu lietotājam', function () {
    $owner = User::factory()->create();
    $subscriber = User::factory()->create();
    createInboxAlert($subscriber);

    $this->actingAs($owner)->post(route('listings.store'), [
        'make' => 'Toyota',
        'model' => 'Corolla',
        'year' => 2020,
        'price' => 15000,
        'fuel_type' => 'benzīns',
        'mileage' => 100000,
    ])->assertRedirect(route('my-listings'));

    $listing = Listing::first();
    $notification = $subscriber->notifications()->first();

    expect($subscriber->notifications()->count())->toBe(1);
    expect($notification->data['listing_id'])->toBe($listing->id);
    expect($notification->data['url'])->toBe(route('listings.show', $listing));
});

test('neatbilstošs sludinājums neizveido paziņojumu', function () {
    $owner = User::factory()->create();
    $subscriber = User::factory()->create();
    createInboxAlert($subscriber);

    $listing = createInboxListing($owner, ['make' => 'Honda', 'model' => 'Civic']);
    $listing->notifyMatchingAlerts();

    expect($subscriber->notifications()->count())->toBe(0);
});

test('īpašnieks nesaņem paziņojumu par savu sludinājumu', function () {
    $owner = User::factory()->create();
    createInboxAlert($owner);

    $listing = createInboxListing($owner);
    $listing->notifyMatchingAlerts();

    expect($owner->notifications()->count())->toBe(0);
});

test('vairāki atbilstoši paziņojumi vienam lietotājam dod vienu ierakstu', function () {
    $owner = User::factory()->create();
    $subscriber = User::factory()->create();
    createInboxAlert($subscriber);
    createInboxAlert($subscriber, ['year_from' => 2019, 'year_to' => 2021]);

    $listing = createInboxListing($owner);
    $listing->notifyMatchingAlerts();

    expect($subscriber->notifications()->count())->toBe(1);
});

test('read-all atzīmē tikai paša lietotāja paziņojumus', function () {
    $owner = User::factory()->create();
    $subscriber = User::factory()->create();
    $other = User::factory()->create();
    createInboxAlert($subscriber);
    createInboxAlert($other);

    $listing = createInboxListing($owner);
    $listing->notifyMatchingAlerts();

    $this->actingAs($subscriber)->post(route('notifications.read-all'))->assertRedirect();

    expect($subscriber->fresh()->unreadNotifications()->count())->toBe(0);
    expect($other->fresh()->unreadNotifications()->count())->toBe(1);
});

test('open pārsūta uz sludinājumu, svešs paziņojums dod 404', function () {
    $owner = User::factory()->create();
    $subscriber = User::factory()->create();
    $other = User::factory()->create();
    createInboxAlert($subscriber);

    $listing = createInboxListing($owner);
    $listing->notifyMatchingAlerts();
    $notification = $subscriber->notifications()->first();

    $this->actingAs($subscriber)->get(route('notifications.open', $notification->id))
        ->assertRedirect($notification->data['url']);

    expect($notification->fresh()->read_at)->not->toBeNull();

    $this->actingAs($other)->get(route('notifications.open', $notification->id))
        ->assertNotFound();
});
